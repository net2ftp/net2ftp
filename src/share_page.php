<?php
declare(strict_types=1);

// Public page of a share link: password form, file list, downloads. Rendered on the server, no JavaScript.

use Net2ftp\App;
use Net2ftp\I18n;
use Net2ftp\Logger;
use Net2ftp\Session;
use Net2ftp\Shares;
use Net2ftp\UserError;

header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');           // the token is in the URL: never send it to other sites
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

$h = static fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$t = static fn(string $s, array $p = []) => I18n::t($s, $p);
$token = (string)($_GET['t'] ?? '');
$self = 'share.php?t=' . rawurlencode($token);

$fmtSize = static function (int $b): string {
    $u = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = 0;
    $v = (float)$b;
    while ($v >= 1024 && $i < 4) {
        $v /= 1024;
        $i++;
    }
    return "\u{2066}" . ($i ? number_format($v, $v < 10 ? 1 : 0) : (string)$b) . ' ' . $u[$i] . "\u{2069}";
};
$fmtDate = static function (int $ts): string {
    if (class_exists('IntlDateFormatter')) {
        $f = new IntlDateFormatter(I18n::language(), IntlDateFormatter::LONG, IntlDateFormatter::SHORT);
        $s = $f->format($ts);
        if (is_string($s)) {
            return $s;
        }
    }
    return date('Y-m-d H:i T', $ts);
};

$page = static function (string $title, string $body, int $status = 200) use ($h, $t): never {
    http_response_code($status);
    header('Content-Type: text/html; charset=utf-8');
    header("Content-Security-Policy: default-src 'none'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");
    $lang = I18n::language();
    $dir = in_array($lang, ['he', 'ar'], true) ? 'rtl' : 'ltr';
    echo '<!doctype html><html lang="', $h($lang), '" dir="', $dir, '"><head><meta charset="utf-8">',
        '<meta name="viewport" content="width=device-width, initial-scale=1">',
        '<meta name="color-scheme" content="light dark"><meta name="robots" content="noindex, nofollow">',
        '<title>', $h($title), ' · ', $h(App::cfg('app_name', 'net2ftp')), '</title>',
        '<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">',
        '<link rel="stylesheet" href="assets/css/app.css"></head><body class="share-body">',
        '<main class="share-card card">', $body, '</main>',
        '<p class="share-foot muted">', $h($t('Shared with {app}', ['app' => App::cfg('app_name', 'net2ftp')])),
        $GLOBALS['n2fShareId'] ?? null ? ' · <a href="page.php?p=abuse&amp;share=' . $h($GLOBALS['n2fShareId']) . '">' . $h($t('Report abuse')) . '</a>' : '',
        ' · <a href="page.php?p=privacy">', $h($t('Privacy policy')), '</a></p>',
        '</body></html>';
    exit;
};
$icon = static fn(string $name) => '<img class="share-ico" alt="" src="assets/img/' . $name . '.svg">';

Net2ftp\Usage::begin(Net2ftp\Usage::SHARES);
try {
    Net2ftp\Blocks::checkIp();
} catch (UserError $e) {
    $page($t('Access blocked'), '<h1>' . $h($e->getMessage()) . '</h1>', 403);
}
$found = Shares::find($token);
Net2ftp\Housekeeping::schedule();
if (!$found) {
    $page($t('Link not found'), '<h1>' . $h($t('This link does not exist or has expired.')) . '</h1><p class="muted">'
        . $h($t('Files shared with a link are deleted when the link expires. Ask the sender for a new link.')) . '</p>', 404);
}
[$base, $m] = $found;
$GLOBALS['n2fShareId'] = $m['id']; // for the "Report abuse" link (the id, never the secret token)
$logConn = ['protocol' => 'share', 'server' => $m['label'] ?? '', 'username' => '(visitor ' . App::clientIp() . ')'];

if (Shares::isExpired($m)) {
    $msg = $m['expires'] < time() ? $t('This link expired on {date}.', ['date' => $fmtDate($m['expires'])])
        : $t('This link has reached its maximum number of downloads.');
    $page($t('Link expired'), '<h1>' . $h($msg) . '</h1><p class="muted">'
        . $h($t('Files shared with a link are deleted when the link expires. Ask the sender for a new link.')) . '</p>', 410);
}

// ---------------------------------------------------------------- password
$cookie = App::cookie('n2f_sp_' . substr($m['id'], 0, 12));
if ($m['password'] !== null && !hash_equals(Shares::passCookie($m), (string)($_COOKIE[$cookie] ?? ''))) {
    $error = '';
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        try {
            if (Shares::checkPassword($base, $m, (string)($_POST['password'] ?? ''))) {
                setcookie($cookie, Shares::passCookie($m), App::cookieOptions(['expires' => $m['expires'], 'httponly' => true, 'samesite' => 'Lax']));
                header('Location: ' . $self, true, 303);
                exit;
            }
            $error = $t('Wrong password.');
        } catch (UserError $e) {
            $error = $e->getMessage();
        }
    }
    $page($t('Password required'), '<h1>' . $icon('lock') . $h($t('This link is protected with a password')) . '</h1>'
        . '<form method="post" action="' . $h($self) . '" class="share-pass">'
        . '<label class="field"><span>' . $h($t('Password')) . '</span><input type="password" name="password" autocomplete="off" required autofocus></label>'
        . ($error !== '' ? '<p class="share-error" role="alert">' . $h($error) . '</p>' : '')
        . '<button class="btn btn-primary btn-lg btn-block">' . $h($t('Open')) . '</button></form>', $error !== '' ? 403 : 200);
}

// ---------------------------------------------------------------- downloads
$send = static function (string $file, string $name, ?string $mime = null): never {
    while (ob_get_level()) {
        ob_end_clean();
    }
    $ascii = preg_replace('/[^\x20-\x7E]|["\\\\]/', '_', $name);
    header('Content-Type: ' . ($mime ?? 'application/octet-stream'));
    header('Content-Length: ' . filesize($file));
    header(sprintf('Content-Disposition: attachment; filename="%s"; filename*=UTF-8\'\'%s', $ascii, rawurlencode($name)));
    header("Content-Security-Policy: default-src 'none'; sandbox");
    $fp = fopen($file, 'rb');
    while (!feof($fp) && !connection_aborted()) {
        echo fread($fp, 1 << 16);
        flush();
    }
    fclose($fp);
    exit;
};

if (isset($_GET['f']) || isset($_GET['all'])) {
    App::timeLimit((int)App::cfg('max_execution_time', 600));
    $all = isset($_GET['all']);
    $rel = (string)($_GET['f'] ?? '');
    $file = $all ? null : Shares::localFile($base, $m, $rel);
    if (!$all && $file === null) {
        $page($t('Link not found'), '<h1>' . $h($t('This file is not part of the share.')) . '</h1><p><a href="' . $h($self) . '">' . $h($t('Back')) . '</a></p>', 404);
    }
    try {
        Net2ftp\Usage::check(''); // daily limit of the visitor's IP
    } catch (UserError $e) {
        $page($t('Download'), '<h1>' . $h($e->getMessage()) . '</h1>', 429);
    }
    if (!Shares::countDownload($base)) {
        $page($t('Link expired'), '<h1>' . $h($t('This link has reached its maximum number of downloads.')) . '</h1>', 410);
    }
    Net2ftp\Usage::add('bytes', (int)($all ? $m['bytes'] : filesize($file)));
    Logger::log('share-download', $logConn, ['entry' => $all ? $m['items'] : [$rel], 'target' => 'share ' . $m['id'],
        'bytes' => $all ? $m['bytes'] : filesize($file), 'count' => $all ? $m['count'] : 1]);
    if (!$all) {
        $send($file, basename($rel));
    }
    // "download all": the zip is written while it is sent (nothing stored on the web server)
    while (ob_get_level()) {
        ob_end_clean();
    }
    $name = (count($m['items']) === 1 ? $m['items'][0] : 'files') . '.zip';
    header('Content-Type: application/zip');
    header(sprintf('Content-Disposition: attachment; filename="%s"; filename*=UTF-8\'\'%s', preg_replace('/[^\x20-\x7E]|["\\\\]/', '_', $name), rawurlencode($name)));
    header("Content-Security-Policy: default-src 'none'; sandbox");
    $zip = new Net2ftp\ZipStream(static function (string $b): void {
        echo $b;
        flush();
    });
    foreach ($m['files'] as $f) {
        if (connection_aborted()) {
            exit;
        }
        $local = $base . '/files/' . $f['path'];
        $zip->beginFile($f['path'], (int)@filemtime($local) ?: null, (int)$f['size']);
        $fp = @fopen($local, 'rb');
        while ($fp && !feof($fp) && !connection_aborted()) {
            $zip->write((string)fread($fp, 1 << 16));
        }
        $fp && fclose($fp);
        $zip->endFile();
    }
    $zip->finish();
    exit;
}

// ---------------------------------------------------------------- the page
$left = $m['maxDownloads'] > 0 ? $m['maxDownloads'] - $m['downloads'] : null;
$rows = '';
foreach (array_slice($m['files'], 0, 1000) as $f) {
    $rows .= '<li><a href="' . $h($self . '&f=' . rawurlencode($f['path'])) . '" download>'
        . $icon('file') . '<span class="share-name" dir="auto">' . $h($f['path']) . '</span></a>'
        . '<span class="share-size muted">' . $h($fmtSize((int)$f['size'])) . '</span></li>';
}
if ($m['count'] > 1000) {
    $rows .= '<li class="muted">' . $h(I18n::tn('… and {n} more', $m['count'] - 1000)) . '</li>';
}
$body = '<div class="share-head">' . $icon('share') . '<div><h1 dir="auto">' . $h($m['title']) . '</h1>'
    . '<p class="muted">' . $h(I18n::tn('{n} files', (int)$m['count'], '{n} file')) . ' · ' . $h($fmtSize((int)$m['bytes'])) . '</p></div></div>'
    . ($m['message'] !== '' ? '<blockquote class="share-msg" dir="auto">' . nl2br($h($m['message'])) . '</blockquote>' : '')
    . ($m['count'] > 1
        ? '<a class="btn btn-primary btn-lg btn-block" href="' . $h($self . '&all=1') . '" download>' . $h($t('Download all (zip)')) . '</a>'
        : ($m['count'] === 1 ? '<a class="btn btn-primary btn-lg btn-block" href="' . $h($self . '&f=' . rawurlencode($m['files'][0]['path'])) . '" download>' . $h($t('Download')) . '</a>' : ''))
    . '<ul class="share-list" translate="no">' . $rows . '</ul>'
    . '<p class="share-meta muted">' . $h($t('Available until {date}.', ['date' => $fmtDate($m['expires'])]))
    . ($left !== null ? ' ' . $h($t('Downloads left: {n}.', ['n' => $left])) : '') . '</p>';
$page($m['title'], $body);
