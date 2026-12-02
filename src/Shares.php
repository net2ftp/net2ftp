<?php
declare(strict_types=1);

namespace Net2ftp;

use Net2ftp\Driver\Driver;

/**
 * Expiring share links, like WeTransfer.
 *
 * When a link is created the selected files are COPIED from the FTP/SSH/S3 server to the shares folder
 * (a snapshot). Visitors download from there, so they never get any access to the server, and the link
 * keeps working when the user logs out. No database is needed: each share is a folder with meta.json.
 *
 *   storage/shares/<id>/meta.json     id = first 40 hex chars of sha256(token)
 *   storage/shares/<id>/files/…       the copied files, original folder structure
 *
 * The token itself is never stored in clear text: someone who can read the shares folder cannot build
 * the links. The creator can see the link again because it is also kept encrypted with the secret key.
 */
final class Shares
{
    public const EXPIRY_CHOICES = [1 / 24, 1, 3, 7, 14, 30];

    public static function cfg(string $key, mixed $default = null): mixed
    {
        $c = (array)App::cfg('shares', []);
        return $c[$key] ?? $default;
    }

    /** Null when share links work, else the reason they don't (translated). */
    public static function problem(): ?string
    {
        if (!self::cfg('enabled', true)) {
            return I18n::t('Share links are disabled on this server.');
        }
        $dir = self::dir();
        if (!is_dir($dir) && !@mkdir($dir, 0700, true)) {
            return I18n::t('Share links need a writable folder ({path}). Please contact the administrator.', ['path' => 'storage/shares']);
        }
        if (!is_writable($dir)) {
            return I18n::t('Share links need a writable folder ({path}). Please contact the administrator.', ['path' => 'storage/shares']);
        }
        return null;
    }

    public static function dir(): string
    {
        return rtrim((string)self::cfg('dir', N2F_ROOT . '/storage/shares'), '/\\');
    }

    /** Identifies "the same connection" (server + user) without storing who it is in clear text. */
    public static function owner(array $publicMeta): string
    {
        ksort($publicMeta);
        return substr(Session::mac('share-owner|' . json_encode($publicMeta)), 0, 32);
    }

    /** Extensions refused in share links by default: programs and scripts that Windows runs on a double-click. */
    public const BLOCKED_TYPES = ['exe', 'scr', 'com', 'pif', 'bat', 'cmd', 'cpl', 'msi', 'msp', 'msc', 'dll', 'jar',
        'vbs', 'vbe', 'jse', 'wsf', 'wsh', 'ps1', 'psm1', 'hta', 'lnk', 'reg', 'scf', 'apk', 'appx', 'msix', 'appinstaller',
        'iso', 'img', 'vhd', 'vhdx'];

    /** @return string[] the blocked extensions in effect (config 'blocked_types'; [] = none) */
    public static function blockedTypes(): array
    {
        $t = self::cfg('blocked_types', null);
        return array_map(static fn($e) => strtolower(ltrim(trim((string)$e), '.')), is_array($t) ? $t : self::BLOCKED_TYPES);
    }

    /** True when a file name has a blocked extension ("invoice.pdf.exe", "setup.EXE.", "x.exe " included). */
    public static function blockedName(string $name): bool
    {
        $name = rtrim(strtolower($name), " .");   // Windows ignores trailing dots and spaces
        $dot = strrpos($name, '.');
        return $dot !== false && in_array(substr($name, $dot + 1), self::blockedTypes(), true);
    }

    /**
     * Why a downloaded file must not be shared, or null: a blocked extension, a Windows program whatever its name
     * ("MZ" header, 'block_programs'), or a zip archive containing a blocked file.
     */
    public static function refusal(string $local, string $name): ?string
    {
        if (self::blockedName($name)) {
            return $name;
        }
        $fp = @fopen($local, 'rb');
        $head = $fp ? (string)fread($fp, 4) : '';
        if ($fp) {
            fclose($fp);
        }
        if (self::cfg('block_programs', true) && str_starts_with($head, 'MZ')) {
            return $name;
        }
        if ($head === "PK\x03\x04" && class_exists(\ZipArchive::class) && self::blockedTypes()) {
            $z = new \ZipArchive();
            if ($z->open($local, \ZipArchive::RDONLY) === true) {
                try {
                    for ($i = 0, $n = min($z->numFiles, 100000); $i < $n; $i++) {
                        $entry = (string)$z->getNameIndex($i);
                        if (self::blockedName(Path::basename(str_replace('\\', '/', $entry)))) {
                            return $name . ' → ' . $entry;
                        }
                    }
                } finally {
                    $z->close();
                }
            }
        }
        return null;
    }

    public static function idFor(string $token): string
    {
        return substr(hash('sha256', $token), 0, 40);
    }

    // ------------------------------------------------------------------ create

    /**
     * Copy the selection to a new share.
     * @param array<int,array{path:string,isDir:bool}> $items
     * @param array{days:float,password:string,maxDownloads:int,message:string} $opt
     */
    public static function create(Driver $d, array $items, array $opt, string $owner, string $label): array
    {
        if ($p = self::problem()) {
            throw new UserError($p, 503);
        }
        self::gc(true);
        $maxDays = (float)self::cfg('max_days', 30);
        $days = max(1 / 24, min($maxDays, (float)$opt['days']));
        $maxBytes = (int)self::cfg('max_bytes', 2 << 30);
        $maxFiles = (int)self::cfg('max_files', 5000);
        $room = (int)self::cfg('total_bytes', 20 << 30) - self::usedBytes();
        if ($room <= 0) {
            throw new UserError('The storage for share links is full. Please try again later or contact the administrator.', 507);
        }
        $ipRoom = DiskQuota::shareRoom();
        if ($ipRoom <= 0) {
            throw self::ipFull();
        }
        $limit = min($maxBytes, $room, $ipRoom);

        $token = rtrim(strtr(base64_encode(random_bytes(24)), '+/', '-_'), '=');
        $id = self::idFor($token);
        $base = self::dir() . '/' . $id;
        $filesDir = $base . '/files';
        if (!@mkdir($filesDir, 0700, true)) {
            throw new UserError('Share links need a writable folder ({path}). Please contact the administrator.', 503, ['path' => 'storage/shares']);
        }
        $list = [];
        $bytes = 0;
        try {
            $walk = function (string $remote, string $rel, bool $isDir) use (&$walk, $d, $filesDir, &$list, &$bytes, $limit, $maxBytes, $maxFiles, $room, $ipRoom): void {
                if ($isDir) {
                    @mkdir($filesDir . '/' . $rel, 0700, true);
                    foreach ($d->listDir($remote) as $e) {
                        if ($e['type'] === 'link' && $e['isDir']) {
                            continue;
                        }
                        $walk(Path::join($remote, $e['name']), $rel . '/' . Path::validName($e['name']), $e['isDir']);
                    }
                    return;
                }
                if (count($list) >= $maxFiles) {
                    throw new UserError('A share link can contain at most {n} files.', 413, ['n' => $maxFiles]);
                }
                $name = Path::basename($rel);
                if (self::blockedName($name)) {
                    throw self::blocked($name);
                }
                $local = $filesDir . '/' . $rel;
                $d->get($remote, $local);
                if (($why = self::refusal($local, $name)) !== null) {
                    throw self::blocked($why);
                }
                $size = (int)filesize($local);
                $bytes += $size;
                if ($bytes > $limit) {
                    throw match (true) {
                        $limit === $ipRoom && $ipRoom < $maxBytes && $ipRoom < $room => self::ipFull(),
                        $limit < $maxBytes => new UserError('The storage for share links is full. Please try again later or contact the administrator.', 507),
                        default => new UserError('A share link can contain at most {size}.', 413, ['size' => FileOps::human($maxBytes)]),
                    };
                }
                $list[] = ['path' => $rel, 'size' => $size];
            };
            foreach ($items as $it) {
                $walk($it['path'], Path::validName(Path::basename($it['path']) ?: 'files'), $it['isDir']);
            }
            if (!$list) {
                throw new UserError('There are no files to share in this selection.');
            }
        } catch (\Throwable $e) {
            App::rrmdirLocal($base);
            throw $e;
        }
        $now = time();
        $names = array_map(static fn($it) => Path::basename($it['path']), $items);
        $meta = [
            'v' => 1, 'id' => $id, 'owner' => $owner, 'label' => $label,
            'title' => count($names) === 1 ? $names[0] : implode(', ', array_slice($names, 0, 3)) . (count($names) > 3 ? ', …' : ''),
            'items' => $names,
            'created' => $now, 'expires' => $now + (int)round($days * 86400),
            'files' => $list, 'count' => count($list), 'bytes' => $bytes,
            'message' => mb_substr(trim($opt['message']), 0, 1000),
            'password' => $opt['password'] !== '' ? password_hash($opt['password'], PASSWORD_DEFAULT) : null,
            'maxDownloads' => max(0, $opt['maxDownloads']), 'downloads' => 0, 'lastDownload' => null,
            'sealed' => Session::seal($token),
            // shown to admins (Admin → Share links) to stop abuse; deleted with the share
            'creatorIp' => App::clientIp(),
        ];
        self::writeMeta($base, $meta);
        return self::describe($meta, $token);
    }

    private static function blocked(string $what): UserError
    {
        SecurityLog::event('share-blocked', 'info', 'Share link refused: blocked file type (' . mb_substr($what, 0, 200) . ')');
        return new UserError('“{name}” can’t be shared: programs and scripts are not allowed in share links on this site.', 415, ['name' => $what]);
    }

    private static function ipFull(): UserError
    {
        return new UserError('Your share links already use the {max} this site keeps per visitor. Delete older share links or wait until they expire.',
            507, ['max' => FileOps::human(DiskQuota::cfg('ip_share_bytes'))]);
    }

    // ------------------------------------------------------------------ owner side

    /** Shares created from this connection (newest first), with their links. */
    public static function listFor(string $owner): array
    {
        $out = [];
        foreach (self::all() as $m) {
            if (hash_equals($m['owner'], $owner)) {
                $out[] = self::describe($m, Session::open((string)$m['sealed']) ?? '');
            }
        }
        usort($out, static fn($a, $b) => $b['created'] <=> $a['created']);
        return $out;
    }

    public static function revoke(string $id, ?string $owner): array
    {
        if (!preg_match('/^[0-9a-f]{40}$/', $id)) {
            throw new UserError('This share link does not exist (anymore).', 404);
        }
        $base = self::dir() . '/' . $id;
        $m = self::readMeta($base);
        if (!$m || ($owner !== null && !hash_equals($m['owner'], $owner))) {
            throw new UserError('This share link does not exist (anymore).', 404);
        }
        App::rrmdirLocal($base);
        return $m;
    }

    public static function describe(array $m, string $token): array
    {
        return [
            'id' => $m['id'], 'title' => $m['title'], 'label' => $m['label'] ?? '', 'url' => $token !== '' ? self::url($token) : null,
            'created' => $m['created'], 'expires' => $m['expires'], 'count' => $m['count'], 'bytes' => $m['bytes'],
            'downloads' => $m['downloads'], 'maxDownloads' => $m['maxDownloads'], 'password' => $m['password'] !== null,
            'message' => $m['message'], 'expired' => self::isExpired($m), 'lastDownload' => $m['lastDownload'],
        ];
    }

    public static function url(string $token): string
    {
        $base = (string)self::cfg('public_url', '');
        if ($base === '') {
            $host = (string)($_SERVER['HTTP_HOST'] ?? 'localhost');
            $dir = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
            $base = (Session::isHttps() ? 'https' : 'http') . '://' . $host . $dir . '/share.php';
        }
        return $base . '?t=' . $token;
    }

    // ------------------------------------------------------------------ visitor side

    /** @return array{0:string,1:array}|null [folder, meta] — also for expired shares, so the page can say so */
    public static function find(string $token): ?array
    {
        if (!preg_match('/^[A-Za-z0-9_-]{20,64}$/', $token)) {
            return null;
        }
        $base = self::dir() . '/' . self::idFor($token);
        $m = self::readMeta($base);
        return $m ? [$base, $m] : null;
    }

    public static function isExpired(array $m): bool
    {
        return $m['expires'] < time() || ($m['maxDownloads'] > 0 && $m['downloads'] >= $m['maxDownloads']);
    }

    /** Count one download (atomically). False when the limit was reached in the meantime. */
    public static function countDownload(string $base): bool
    {
        $fp = @fopen($base . '/meta.json', 'c+');
        if (!$fp) {
            return false;
        }
        try {
            flock($fp, LOCK_EX);
            $m = json_decode((string)stream_get_contents($fp), true);
            if (!is_array($m) || self::isExpired($m)) {
                return false;
            }
            $m['downloads']++;
            $m['lastDownload'] = time();
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($m, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            fflush($fp);
            return true;
        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }

    /**
     * Password attempts are limited per share (10 per 15 minutes), so a short password cannot be
     * brute-forced. Returns true when the password is right.
     */
    public static function checkPassword(string $base, array $m, string $password): bool
    {
        $file = $base . '/attempts.json';
        $now = time();
        $tries = array_values(array_filter((array)json_decode((string)@file_get_contents($file), true), static fn($t) => is_int($t) && $t > $now - 900));
        if (count($tries) >= 10) {
            throw new UserError('Too many wrong passwords. Please wait 15 minutes and try again.', 429);
        }
        if (password_verify($password, (string)$m['password'])) {
            return true;
        }
        $tries[] = $now;
        @file_put_contents($file, json_encode($tries), LOCK_EX);
        usleep(random_int(200000, 500000));
        return false;
    }

    /** Value of the cookie that proves the visitor entered the password of this share. */
    public static function passCookie(array $m): string
    {
        return substr(Session::mac('share-pass|' . $m['id'] . '|' . $m['password']), 0, 32);
    }

    /** Safe local path of a file in the share, or null. */
    public static function localFile(string $base, array $m, string $rel): ?string
    {
        foreach ($m['files'] as $f) {
            if ($f['path'] === $rel) {
                $p = $base . '/files/' . $rel;
                return is_file($p) ? $p : null;
            }
        }
        return null;
    }

    // ------------------------------------------------------------------ housekeeping

    /** @return \Generator<array> meta of every share */
    public static function all(): \Generator
    {
        foreach (glob(self::dir() . '/*/meta.json') ?: [] as $f) {
            $m = self::readMeta(dirname($f));
            if ($m) {
                yield $m;
            }
        }
    }

    public static function usedBytes(): int
    {
        $sum = 0;
        foreach (self::all() as $m) {
            $sum += (int)$m['bytes'];
        }
        return $sum;
    }

    /** Delete expired shares (their files at once; nothing is kept). */
    public static function gc(bool $always = false): int
    {
        if (!$always && random_int(1, 20) !== 1) {
            return 0;
        }
        $n = 0;
        foreach (glob(self::dir() . '/*', GLOB_ONLYDIR) ?: [] as $base) {
            $m = self::readMeta($base);
            // a folder without meta.json is a share that failed while being created (or is being created now)
            if (($m && self::isExpired($m)) || (!$m && filemtime($base) < time() - 86400)) {
                App::rrmdirLocal($base);
                $n++;
            }
        }
        return $n;
    }

    private static function readMeta(string $base): ?array
    {
        $json = @file_get_contents($base . '/meta.json');
        $m = $json === false ? null : json_decode($json, true);
        return is_array($m) && ($m['v'] ?? 0) === 1 ? $m : null;
    }

    private static function writeMeta(string $base, array $m): void
    {
        $tmp = $base . '/meta.json.tmp';
        if (@file_put_contents($tmp, json_encode($m, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX) === false || !App::replaceFile($tmp, $base . '/meta.json')) {
            App::rrmdirLocal($base);
            throw new UserError('Share links need a writable folder ({path}). Please contact the administrator.', 503, ['path' => 'storage/shares']);
        }
    }
}
