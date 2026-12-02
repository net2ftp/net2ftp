<?php
declare(strict_types=1);

namespace Net2ftp;

/**
 * Abuse reports and GDPR requests submitted through the public pages.
 *
 * Stored as JSON files (no database needed, so reports still arrive when MySQL is down), shown in
 * admin.php → Requests, and optionally e-mailed to site.notify_email.
 *
 * Spam protection without third-party CAPTCHAs (which would need consent for their cookies):
 *  - a CSRF token bound to the session,
 *  - a signed "form shown at" time: forms sent in under 3 seconds or after 2 hours are refused,
 *  - a honeypot field that people don't see but bots fill in,
 *  - at most site.requests_per_hour submissions per IP,
 *  - length limits on every field.
 */
final class SiteRequests
{
    public const ABUSE_TYPES = ['defacement', 'access', 'malware', 'phishing', 'spam', 'copyright', 'other'];
    public const GDPR_TYPES = ['access', 'rectification', 'erasure', 'restriction', 'portability', 'objection', 'consent'];

    public static function dir(): string
    {
        $s = (array)App::cfg('site', []);
        return rtrim((string)($s['requests_dir'] ?? N2F_ROOT . '/storage/requests'), '/\\');
    }

    /** Hidden fields every form carries. */
    public static function formToken(): array
    {
        $t = (string)time();
        return ['_csrf' => Session::csrf(), '_t' => $t . '.' . substr(Session::mac('form|' . $t), 0, 16)];
    }

    /**
     * Validate and store a submission.
     * @param 'abuse'|'gdpr' $kind
     * @return array{ok:bool, errors:array<string,string>, ref?:string}
     */
    public static function submit(string $kind, array $in): array
    {
        $errors = [];
        // --- bot and replay checks (one generic message: no hints for bots)
        $generic = I18n::t('Your request could not be sent. Please reload the page and try again.');
        if (!hash_equals(Session::csrf(), (string)($in['_csrf'] ?? ''))) {
            return ['ok' => false, 'errors' => ['_form' => $generic]];
        }
        [$ts, $sig] = array_pad(explode('.', (string)($in['_t'] ?? ''), 2), 2, '');
        $age = time() - (int)$ts;
        if (!preg_match('/^\d{9,11}$/', $ts) || !hash_equals(substr(Session::mac('form|' . $ts), 0, 16), $sig) || $age > 7200) {
            return ['ok' => false, 'errors' => ['_form' => $generic]];
        }
        if ($age < 3 || trim((string)($in['website'] ?? '')) !== '') {          // too fast, or honeypot filled
            return ['ok' => false, 'errors' => ['_form' => $generic]];
        }
        if (self::recentFromIp() >= (int)(((array)App::cfg('site', []))['requests_per_hour'] ?? 5)) {
            return ['ok' => false, 'errors' => ['_form' => I18n::t('Too many requests from your address. Please try again in an hour, or write to us by e-mail.')]];
        }

        // --- fields
        $str = static function (string $k, int $max) use ($in): string {
            $v = trim(str_replace("\0", '', (string)($in[$k] ?? '')));
            return mb_substr(preg_replace('/\r\n?/', "\n", $v) ?? '', 0, $max);
        };
        $data = [
            'name'  => $str('name', 200),
            'email' => $str('email', 254),
            'message' => $str('message', 5000),
        ];
        if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = I18n::t('Please enter a valid e-mail address so that we can answer you.');
        }
        if ($kind === 'abuse') {
            $data['type'] = in_array($in['type'] ?? '', self::ABUSE_TYPES, true) ? $in['type'] : '';
            $data['url'] = $str('url', 1000);
            $data['server'] = $str('server', 300);
            $data['when'] = $str('when', 100);
            $data['share'] = preg_match('/^[0-9a-f]{40}$/', (string)($in['share'] ?? '')) ? (string)$in['share'] : '';
            if ($data['type'] === '') {
                $errors['type'] = I18n::t('Please choose what happened.');
            }
            if ($data['url'] === '' && $data['server'] === '' && $data['share'] === '') {
                $errors['server'] = I18n::t('Please tell us which server, web page or share link is affected.');
            }
            if (mb_strlen($data['message']) < 20) {
                $errors['message'] = I18n::t('Please describe what happened (at least 20 characters).');
            }
        } else {
            $data['type'] = in_array($in['type'] ?? '', self::GDPR_TYPES, true) ? $in['type'] : '';
            $data['identifiers'] = $str('identifiers', 2000);
            $data['confirm'] = !empty($in['confirm']);
            if ($data['type'] === '') {
                $errors['type'] = I18n::t('Please choose the type of request.');
            }
            if ($data['name'] === '') {
                $errors['name'] = I18n::t('Please enter your name.');
            }
            if ($data['identifiers'] === '') {
                $errors['identifiers'] = I18n::t('Please tell us how to find your data (IP addresses, servers, user names, dates).');
            }
            if (!$data['confirm']) {
                $errors['confirm'] = I18n::t('Please confirm that the request concerns your own data.');
            }
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }

        // --- store
        $dir = self::dir();
        if (!is_dir($dir) && !@mkdir($dir, 0700, true)) {
            error_log('net2ftp: cannot create ' . $dir);
            return ['ok' => false, 'errors' => ['_form' => I18n::t('Your request could not be saved. Please write to us by e-mail.')]];
        }
        $ref = strtoupper($kind === 'abuse' ? 'A' : 'G') . '-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $rec = ['v' => 1, 'ref' => $ref, 'kind' => $kind, 'status' => 'open', 'created' => time(),
            'ip' => App::clientIp(), 'agent' => mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 300),
            'lang' => I18n::language()] + $data;
        $file = $dir . '/' . date('Ymd-His') . '-' . $ref . '.json';
        if (@file_put_contents($file, json_encode($rec, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
            return ['ok' => false, 'errors' => ['_form' => I18n::t('Your request could not be saved. Please write to us by e-mail.')]];
        }
        @chmod($file, 0600);
        Logger::log($kind === 'abuse' ? 'abuse-report' : 'gdpr-request', ['protocol' => 'web', 'server' => '', 'username' => $data['email']],
            ['target' => $ref, 'message' => $data['type']]);
        self::notify($rec);
        return ['ok' => true, 'errors' => [], 'ref' => $ref];
    }

    /** All requests, newest first. */
    public static function all(): array
    {
        $out = [];
        foreach (glob(self::dir() . '/*.json') ?: [] as $f) {
            $r = json_decode((string)@file_get_contents($f), true);
            if (is_array($r) && ($r['v'] ?? 0) === 1) {
                $out[] = $r + ['_file' => basename($f)];
            }
        }
        usort($out, static fn($a, $b) => $b['created'] <=> $a['created']);
        return $out;
    }

    /** Admin: mark done/open, or delete. */
    public static function update(string $file, string $action): void
    {
        if (!preg_match('/^[0-9]{8}-[0-9]{6}-[AG]-[0-9]{6}-[0-9A-F]{6}\.json$/', $file)) {
            return;
        }
        $path = self::dir() . '/' . $file;
        if ($action === 'delete') {
            @unlink($path);
            return;
        }
        $r = json_decode((string)@file_get_contents($path), true);
        if (is_array($r)) {
            $r['status'] = $action === 'done' ? 'done' : 'open';
            @file_put_contents($path, json_encode($r, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        }
    }

    private static function recentFromIp(): int
    {
        $ip = App::clientIp();
        $n = 0;
        $since = date('Ymd-His', time() - 3600);
        foreach (glob(self::dir() . '/*.json') ?: [] as $f) {
            if (strcmp(basename($f), $since) < 0) {
                continue; // file names start with the date: older than an hour
            }
            $r = json_decode((string)@file_get_contents($f), true);
            if (is_array($r) && ($r['ip'] ?? '') === $ip) {
                $n++;
            }
        }
        return $n;
    }

    private static function notify(array $r): void
    {
        $to = (string)(((array)App::cfg('site', []))['notify_email'] ?? '');
        if ($to === '' || !function_exists('mail') || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return;
        }
        $lines = [];
        foreach ($r as $k => $v) {
            if ($k !== 'v') {
                $lines[] = str_pad($k . ':', 13) . (is_bool($v) ? ($v ? 'yes' : 'no') : (string)$v);
            }
        }
        // the visitor's address goes into the body only: never into headers (header injection)
        @mail($to, 'net2ftp ' . ($r['kind'] === 'abuse' ? 'abuse report' : 'GDPR request') . ' ' . $r['ref'],
            implode("\n", $lines) . "\n\nSee admin.php → Requests.", "Content-Type: text/plain; charset=UTF-8");
    }
}
