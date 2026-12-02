<?php
declare(strict_types=1);

// Public information pages: page.php?p=<slug>. Server-rendered, no JavaScript.
// Page bodies live in src/pages/<language>/<slug>.php; a missing translation falls back to English.

use Net2ftp\App;
use Net2ftp\I18n;
use Net2ftp\Session;
use Net2ftp\SiteRequests;

$site = (array)App::cfg('site', []);
Net2ftp\Housekeeping::schedule();
$h = static fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$t = static fn(string $s, array $p = []) => I18n::t($s, $p);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'none'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");

if (empty($site['pages']) && array_key_exists('pages', $site)) {
    http_response_code(404);
    exit('Not found');
}

// ---------------------------------------------------------------- pages (slug => [menu title, nav group])
$pages = [
    'screenshots' => ['Screenshots', 'nav'],
    'features'    => ['Features', 'nav'],
    'download'    => ['Download', 'nav'],
    'help'        => ['How to use', 'nav'],
    'install'     => ['Install', 'nav'],
    'guides'      => ['Guides', 'nav'],
    // guide pages: listed on "Guides", in the sitemap, and linked from each other (not in the menus)
    'online-ftp'     => ['Online FTP client', 'guide'],
    'sftp-client'    => ['Web-based SFTP client', 'guide'],
    's3-browser'     => ['Amazon S3 in the browser', 'guide'],
    'edit-online'    => ['Edit files online', 'guide'],
    'large-uploads'  => ['Upload large files', 'guide'],
    'faq'            => ['Questions and answers', 'guide'],
    'active-passive' => ['Active and passive FTP', 'guide'],
    'ftp-ftps-sftp'  => ['FTP, FTPS or SFTP?', 'guide'],
    'move-website'   => ['Move a website to a new server', 'guide'],
    'ftp-links'      => ['Open FTP links in the browser', 'guide'],
    'abuse'      => ['Report abuse', 'foot'],
    'privacy'     => ['Privacy policy', 'foot'],
    'gdpr'        => ['GDPR request', 'foot'],
    'disclaimer'  => ['Disclaimer', 'foot'],
];
if (App::edition() === 'reduced') {
    // own installation: only the legal pages; links to the product pages go to the login page
    foreach ($pages as $s => [, $group]) {
        if ($group === 'nav' || $group === 'guide') {
            unset($pages[$s]);
        }
    }
    if (!isset($pages[(string)($_GET['p'] ?? '')])) {
        header('Location: ./', true, 302);
        exit;
    }
}
$slug = (string)($_GET['p'] ?? 'features');
$notFound = !isset($pages[$slug]);
if ($notFound) {
    http_response_code(404);
    $slug = 'features';
}
// ---------------------------------------------------------------- language
// Every language has its own address, page.php?p=features&hl=fr, so that search engines can find and
// index each translation (the cookie alone would show them English only). Without hl, the cookie or the
// browser's language decides; that address is the "x-default" for search engines.
$remember = static function (string $code): void {
    if (($_COOKIE[App::cookie('n2f_lang')] ?? '') === $code) {
        return;
    }
    // like the app: the choice survives browser restarts only with "Preferences" consent
    $consent = json_decode(rawurldecode((string)($_COOKIE[App::cookie('n2f_consent')] ?? '')), true);
    $persist = is_array($consent) && !empty($consent['preferences']);
    setcookie(App::cookie('n2f_lang'), $code, App::cookieOptions(['expires' => $persist ? time() + 365 * 86400 : 0, 'samesite' => 'Lax']));
};
// old links (?lang=fr) → the address of that language
if (isset($_GET['lang']) && in_array($_GET['lang'], I18n::LANGUAGES, true)) {
    $q = $_GET;
    $q['hl'] = $q['lang'];
    unset($q['lang']);
    header('Location: page.php?' . http_build_query($q), true, 301);
    exit;
}
$hl = (string)($_GET['hl'] ?? '');
if (in_array($hl, I18n::LANGUAGES, true)) {
    I18n::useLanguage($hl);
    $remember($hl);   // a visitor who arrives on a French page keeps French in the app
} else {
    $hl = '';
}
$lang = I18n::language();
/** Link to an information page in the current language. */
$url = static fn(string $s, array $q = []) => 'page.php?' . http_build_query(['p' => $s, 'hl' => $lang] + $q);
/** Absolute address of a page in a given language (canonical, hreflang, sitemap, Open Graph). */
$abs = static fn(string $s, ?string $l) => App::baseUrl() . 'page.php?' . http_build_query(['p' => $s] + ($l ? ['hl' => $l] : []));

// ---------------------------------------------------------------- forms (abuse / GDPR)
$form = ['values' => [], 'errors' => [], 'sent' => null];
if ($slug === 'abuse' || $slug === 'gdpr') {
    Session::start();
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $r = SiteRequests::submit($slug, $_POST);
        if ($r['ok']) {
            // Post/Redirect/Get: a reload doesn't send the form twice
            $_SESSION['n2f_form_ref'] = $r['ref'];
            header('Location: ' . $url($slug, ['sent' => 1]), true, 303);
            exit;
        }
        $form['values'] = $_POST;
        $form['errors'] = $r['errors'];
        http_response_code(422);
    } elseif (isset($_GET['sent']) && !empty($_SESSION['n2f_form_ref'])) {
        $form['sent'] = (string)$_SESSION['n2f_form_ref'];
    }
    $form['token'] = SiteRequests::formToken();
}
$v = static fn(string $k, string $default = '') => $h($form['values'][$k] ?? $default);
$err = static fn(string $k) => isset($form['errors'][$k]) ? '<span class="pg-err" role="alert">' . $h($form['errors'][$k]) . '</span>' : '';
$hidden = static function () use ($form, $h): string {
    $o = '';
    foreach ($form['token'] ?? [] as $k => $val) {
        $o .= '<input type="hidden" name="' . $h($k) . '" value="' . $h($val) . '">';
    }
    // honeypot: hidden from people (and from screen readers), bots fill it in
    return $o . '<div class="pg-hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>';
};

// ---------------------------------------------------------------- body
$file = N2F_ROOT . '/src/pages/' . $lang . '/' . $slug . '.php';
$translated = is_file($file);
if (!$translated) {
    $file = N2F_ROOT . '/src/pages/en/' . $slug . '.php';
}
$app = (string)App::cfg('app_name', 'net2ftp');
$version = N2F_VERSION;

// Title, description and keywords per page, translated (catalog). Google ignores the keywords tag,
// Bing and some others still read it; the description is often shown as the snippet in the results.
// Defined before the body: the Guides page lists the guides with their descriptions.
$tagline = $t('Web-based FTP, SFTP/SSH and Amazon S3 file manager');
$seo = [
    'screenshots' => [$t('See {app} at work: the file list, code editor, search, resumable uploads, copy jobs, SSH terminal and share links, on a computer and on a phone.', ['app' => $app]),
        $t('web FTP client screenshots, online file manager, browser FTP, SFTP in the browser')],
    'features' => [$t('{app} is a free, open-source web FTP, SFTP/SSH and Amazon S3 client: resumable uploads, copy jobs of any size, zip, code editor, SSH terminal and share links. Nothing to install.', ['app' => $app]),
        $t('web FTP client, online FTP, FTP in the browser, web SFTP client, Amazon S3 file manager, online file manager, FTPS, SSH, free, open source')],
    'download' => [$t('Download {app}, the free and open-source web FTP, SFTP and Amazon S3 client, and install it on your own server with PHP and MySQL.', ['app' => $app]),
        $t('download web FTP client, self-hosted FTP client, PHP FTP client, open source file manager, net2ftp download')],
    'help' => [$t('How to use {app}: connect to FTP, SFTP or S3, upload and resume large files, edit, copy whole folders as jobs, use the SSH terminal and create share links.', ['app' => $app]),
        $t('how to use web FTP, upload files to FTP server online, edit files on FTP server, chmod online, unzip on server')],
    'install' => [$t('Install {app} on your own Linux server with Apache, PHP and MySQL in about 15 minutes: step-by-step guide with all commands.', ['app' => $app]),
        $t('install web FTP client, self-hosted file manager, PHP FTP client installation, Apache, MySQL')],
    'guides' => [$t('Guides for {app}: use FTP, SFTP and Amazon S3 in the browser, upload large files, edit online, fix passive-mode problems and move a website.', ['app' => $app]),
        $t('FTP guide, SFTP guide, web FTP tutorial, FTP help')],
    'online-ftp' => [$t('Use FTP in your browser with {app}: upload, download, edit and organise files on any FTP or FTPS server. Free, nothing to install, works on any computer and phone.', ['app' => $app]),
        $t('online FTP client, web FTP, FTP in the browser, browser FTP client, FTP without installing, free online FTP')],
    'sftp-client' => [$t('A free web-based SFTP client with an SSH terminal: log in with a password or a private key, manage files and run commands in your browser.', ['app' => $app]),
        $t('web SFTP client, online SFTP, SFTP in the browser, SSH in the browser, web SSH terminal, SFTP private key')],
    's3-browser' => [$t('Browse and manage Amazon S3 buckets in your browser: upload large files, download as zip, copy, share and edit. Also for MinIO, Wasabi, Cloudflare R2 and other S3-compatible storage.', ['app' => $app]),
        $t('Amazon S3 browser, S3 file manager, S3 web client, browse S3 bucket online, MinIO, Wasabi, Cloudflare R2')],
    'edit-online' => [$t('Edit files directly on your FTP or SFTP server: a code editor with syntax highlighting, search and replace across files, and protection against overwriting changes.', ['app' => $app]),
        $t('edit files on FTP server online, online code editor FTP, edit PHP file online, edit website files in browser')],
    'large-uploads' => [$t('Upload large files and whole folders to an FTP, SFTP or S3 server from your browser, with uploads that continue where they stopped after an interruption.', ['app' => $app]),
        $t('upload large file FTP, resumable upload, upload folder FTP online, FTP upload browser, large file transfer')],
    'faq' => [$t('Answers about {app}: costs, security of your password, supported servers, ports, passive mode, large files, limits and installing it yourself.', ['app' => $app]),
        $t('net2ftp FAQ, web FTP questions, is web FTP safe, FTP port, FTP passive mode')],
    'active-passive' => [$t('Active and passive FTP explained: how the two modes work, which one to choose, and how to fix listings that time out or passive mode that is not answered.', ['app' => $app]),
        $t('active vs passive FTP, FTP passive mode, PASV, FTP data connection, FTP timeout, FTP firewall')],
    'ftp-ftps-sftp' => [$t('FTP, FTPS and SFTP compared: encryption, ports, firewalls and logins, and which one to choose for your website or server.', ['app' => $app]),
        $t('FTP vs SFTP, FTPS vs SFTP, FTP over TLS, secure file transfer, FTP port 21, SFTP port 22')],
    'move-website' => [$t('Move a website to a new server in your browser: download it as one zip, upload it, extract it on the new server, set permissions and update the configuration.', ['app' => $app]),
        $t('move website to new server, migrate website FTP, transfer website files, copy website between servers')],
    'ftp-links' => [$t('Chrome, Firefox and Edge no longer open ftp:// links. With {app} they open again in your browser with one click, or follow these other ways to get the files.', ['app' => $app]),
        $t('open FTP link in Chrome, ftp:// link not working, Chrome FTP support removed, Firefox FTP, open ftp link in browser')],
    'abuse' => [$t('Report misuse of {app}: a changed website or a share link with malware, phishing or illegal content.', ['app' => $app]),
        $t('report abuse')],
    'privacy' => [$t('Which personal data {app} processes, why, for how long, and your rights.', ['app' => $app]),
        $t('privacy policy, GDPR')],
    'gdpr' => [$t('Ask which personal data we hold about you, and have it corrected or deleted (GDPR, FADP).', ['app' => $app]),
        $t('GDPR request, data protection')],
    'disclaimer' => [$t('Terms of use and disclaimer of {app}.', ['app' => $app]),
        $t('terms of use, disclaimer')],
];

$pageLd = [];   // structured data a page adds itself (FAQ, article)
ob_start();
require $file;
$body = (string)ob_get_clean();

$title = $t($pages[$slug][0]);
$dir = in_array($lang, ['he', 'ar'], true) ? 'rtl' : 'ltr';
$names = ['en' => 'English', 'de' => 'Deutsch', 'es' => 'Español', 'fr' => 'Français', 'nl' => 'Nederlands', 'ru' => 'Русский', 'zh-Hans' => '简体中文',
    'zh-Hant' => '繁體中文', 'ja' => '日本語', 'he' => 'עברית', 'ar' => 'العربية'];
$self = $_GET;
unset($self['hl'], $self['lang'], $self['sent']);

// ---------------------------------------------------------------- search engines and link previews
[$description, $keywords] = $seo[$slug];
$indexable = !$notFound && !in_array($slug, ['abuse', 'gdpr'], true) && !isset($_GET['sent']) && !App::noindex();
if (App::noindex()) {
    header('X-Robots-Tag: noindex, nofollow');   // a test installation (site.noindex)
}
$envLabel = App::label();
$ogLocale = ['en' => 'en_US', 'de' => 'de_DE', 'es' => 'es_ES', 'fr' => 'fr_FR', 'nl' => 'nl_NL', 'ru' => 'ru_RU', 'zh-Hans' => 'zh_CN',
    'zh-Hant' => 'zh_TW', 'ja' => 'ja_JP', 'he' => 'he_IL', 'ar' => 'ar_AR'];
$base = App::baseUrl();
$image = $base . 'assets/img/og-image.png';
// Structured data (schema.org): the breadcrumb on every page; on the product pages, what net2ftp is.
$ld = [['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => $app, 'item' => $base],
    ['@type' => 'ListItem', 'position' => 2, 'name' => $title, 'item' => $abs($slug, $lang)],
]]];
if (in_array($slug, ['features', 'screenshots', 'download', 'install', 'help', 'online-ftp', 'sftp-client', 's3-browser', 'edit-online', 'large-uploads'], true)) {
    $ld[] = ['@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => $app,
        'description' => $seo['features'][0], 'url' => $base,
        'applicationCategory' => 'BusinessApplication', 'applicationSubCategory' => 'FTP client',
        'operatingSystem' => 'Any (web browser)', 'softwareVersion' => $version,
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
        'license' => 'https://www.gnu.org/licenses/gpl-2.0.html', 'isAccessibleForFree' => true,
        'inLanguage' => I18n::LANGUAGES, 'screenshot' => $base . 'assets/img/screenshots/browse.webp',
        'image' => $image, 'downloadUrl' => $abs('download', null), 'installUrl' => $abs('install', null)];
}
foreach ($pageLd as $item) {
    $ld[] = $item;
}
$json = static fn($v) => json_encode($v, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
?><!doctype html>
<html lang="<?= $h($lang) ?>" dir="<?= $dir ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<title><?= $envLabel !== '' ? '[' . $h($envLabel) . '] ' : '' ?><?= $h($title) ?> – <?= $h($app) ?>: <?= $h($tagline) ?></title>
<meta name="description" content="<?= $h($description) ?>">
<meta name="keywords" content="<?= $h($keywords) ?>">
<?php if ($indexable): ?>
<link rel="canonical" href="<?= $h($abs($slug, $lang)) ?>">
<?php foreach (I18n::LANGUAGES as $l): ?>
<link rel="alternate" hreflang="<?= $h($l) ?>" href="<?= $h($abs($slug, $l)) ?>">
<?php endforeach ?>
<link rel="alternate" hreflang="x-default" href="<?= $h($abs($slug, null)) ?>">
<?php else: ?>
<meta name="robots" content="noindex">
<?php endif ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= $h($app) ?>">
<meta property="og:title" content="<?= $h($title . ' – ' . $app) ?>">
<meta property="og:description" content="<?= $h($description) ?>">
<meta property="og:url" content="<?= $h($abs($slug, $lang)) ?>">
<meta property="og:image" content="<?= $h($image) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="<?= $h($ogLocale[$lang] ?? 'en_US') ?>">
<?php foreach ($ogLocale as $l => $loc): if ($l === $lang) continue; ?>
<meta property="og:locale:alternate" content="<?= $h($loc) ?>">
<?php endforeach ?>
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="assets/css/app.css?v=<?= (int)@filemtime(N2F_ROOT . '/public/assets/css/app.css') ?>">
<?php foreach ($ld as $item): ?>
<script type="application/ld+json"><?= $json($item) ?></script>
<?php endforeach ?>
</head>
<body class="pg-body">
<header class="pg-top"><div class="pg-wrap">
  <a class="brand" href="./" translate="no"><img src="assets/img/logo.svg" alt="" width="30" height="30"><span><?= $h($app) ?></span><?php if ($envLabel !== ''): ?><span class="env-badge"><?= $h($envLabel) ?></span><?php endif ?></a>
  <nav class="pg-nav" aria-label="<?= $h($t('Main')) ?>">
    <?php foreach ($pages as $s => [$label, $group]): if ($group !== 'nav') continue; ?>
      <a href="<?= $h($url($s)) ?>"<?= $s === $slug ? ' aria-current="page"' : '' ?>><?= $h($t($label)) ?></a>
    <?php endforeach ?>
  </nav>
  <details class="pg-lang" translate="no">
    <summary><?= $h($names[$lang] ?? $lang) ?></summary>
    <ul><?php foreach ($names as $code => $name): ?>
      <li><a href="<?= $h('page.php?' . http_build_query(['p' => $slug] + $self + ['hl' => $code])) ?>" lang="<?= $h($code) ?>" hreflang="<?= $h($code) ?>"<?= $code === $lang ? ' aria-current="true"' : '' ?>><?= $h($name) ?></a></li>
    <?php endforeach ?></ul>
  </details>
  <a class="btn btn-primary pg-login" href="./"><?= $h($t('Log in')) ?></a>
</div></header>

<main class="pg-main pg-<?= $h($slug) ?>"><div class="pg-wrap">
  <?php if (!$translated && $lang !== 'en'): ?>
    <p class="pg-note" lang="<?= $h($lang) ?>"><?= $h($t('This page is not available in your language yet. It is shown in English.')) ?></p>
  <?php endif ?>
  <div lang="<?= $translated ? $h($lang) : 'en' ?>" dir="<?= $translated ? $dir : 'ltr' ?>" class="pg-content"><?= $body ?></div>
</div></main>

<footer class="pg-foot"><div class="pg-wrap">
  <span>© <?= date('Y') ?> <?= $h($site['operator'] ?? $app) ?> · <span class="powered"><?= $t('Powered by <a href="https://www.net2ftp.com/">net2ftp</a>') /* trusted catalog text with a link */ ?></span></span>
  <nav aria-label="<?= $h($t('Legal')) ?>">
    <?php foreach ($pages as $s => [$label, $group]): if ($group === 'guide') continue; ?>
      <a href="<?= $h($url($s)) ?>"<?= $s === $slug ? ' aria-current="page"' : '' ?>><?= $h($t($label)) ?></a>
    <?php endforeach ?>
  </nav>
</div></footer>
</body>
</html>
