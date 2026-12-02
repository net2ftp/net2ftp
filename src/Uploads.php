<?php
declare(strict_types=1);

namespace Net2ftp;

/**
 * State of resumable uploads.
 *
 * The browser sends a file in chunks; each chunk goes straight on to the server:
 *  - FTP / SFTP ("append"): appended to "<folder>/.<name>.n2fpart", renamed to the real name after the last chunk;
 *  - S3 ("s3"): one multipart-upload part per chunk, completed after the last one;
 *  - "local": collected on the web server and sent at the end (small S3 files, servers that refuse appending).
 *
 * The state is keyed by account + target + size + the file's modification time, so uploading the same file
 * to the same place again — after a network error, a crash, or the next day in another browser session —
 * continues where it stopped. It holds no passwords. Files: tmp_dir/uploads/<account>/<key>.json (+ .part).
 */
final class Uploads
{
    /** Uploads not touched for this long are forgotten (and their part files cleaned up when possible). */
    public const KEEP_DAYS = 7;

    public static function dir(string $account): string
    {
        $d = App::tmpDir() . '/uploads/' . preg_replace('/[^a-f0-9]/', '', $account);
        if (!is_dir($d) && !@mkdir($d, 0700, true) && !is_dir($d)) {
            throw new UserError('The folder for temporary files is not writable.', 500);
        }
        return $d;
    }

    public static function key(string $account, string $target, int $size, int $lastModified): string
    {
        return substr(hash('sha256', $account . '|' . $target . '|' . $size . '|' . $lastModified), 0, 32);
    }

    public static function valid(string $key): bool
    {
        return (bool)preg_match('/^[a-f0-9]{32}$/', $key);
    }

    public static function load(string $account, string $key): ?array
    {
        $f = self::dir($account) . '/' . $key . '.json';
        if (!self::valid($key) || !is_file($f)) {
            return null;
        }
        $st = json_decode((string)@file_get_contents($f), true);
        if (!is_array($st) || (int)($st['updated'] ?? 0) < time() - self::KEEP_DAYS * 86400) {
            return null;
        }
        return $st;
    }

    public static function save(string $account, string $key, array $st): void
    {
        $st['updated'] = time();
        file_put_contents(self::dir($account) . '/' . $key . '.json', json_encode($st, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    public static function localPart(string $account, string $key): string
    {
        return self::dir($account) . '/' . $key . '.part';
    }

    public static function delete(string $account, string $key): void
    {
        if (!self::valid($key)) {
            return;
        }
        @unlink(self::dir($account) . '/' . $key . '.json');
        @unlink(self::localPart($account, $key));
    }

    /** Forget other unfinished uploads to the same target (they share its part file, which a new upload replaces). */
    public static function forgetTarget(string $account, string $target, string $keep): void
    {
        foreach (glob(self::dir($account) . '/*.json') ?: [] as $f) {
            $key = basename($f, '.json');
            if ($key === $keep) {
                continue;
            }
            $st = json_decode((string)@file_get_contents($f), true);
            if (is_array($st) && ($st['target'] ?? '') === $target) {
                self::delete($account, $key);
            }
        }
    }

    /** Unfinished uploads of this account, newest first (for "continue where you stopped"). */
    public static function listFor(string $account): array
    {
        $out = [];
        foreach (glob(self::dir($account) . '/*.json') ?: [] as $f) {
            $key = basename($f, '.json');
            $st = self::load($account, $key);
            if (!$st || (int)$st['offset'] <= 0 || (int)$st['offset'] >= (int)$st['size']) {
                continue;
            }
            $out[] = ['uploadId' => $key, 'path' => $st['target'], 'name' => Path::basename($st['target']),
                'dir' => Path::parent($st['target']), 'size' => (int)$st['size'], 'offset' => (int)$st['offset'],
                'lastModified' => (int)$st['lastModified'], 'updated' => (int)$st['updated']];
        }
        usort($out, static fn($a, $b) => $b['updated'] <=> $a['updated']);
        return array_slice($out, 0, 50);
    }

    /** Hidden part file next to the target, renamed to the real name when the upload is complete. */
    public static function partPath(string $target): string
    {
        return Path::join(Path::parent($target), '.' . Path::basename($target) . '.n2fpart');
    }

    // ---- incremental SHA-256 (mass-upload detection), kept across chunks and sessions ----

    public static function hashStart(int $size): ?string
    {
        return $size <= 100 << 20 ? base64_encode(serialize(hash_init('sha256'))) : null;
    }

    public static function hashUpdate(?string $ctx, string $file): ?string
    {
        if ($ctx === null) {
            return null;
        }
        $h = @unserialize(base64_decode($ctx), ['allowed_classes' => [\HashContext::class]]);
        if (!$h instanceof \HashContext) {
            return null;
        }
        hash_update_file($h, $file);
        return base64_encode(serialize($h));
    }

    public static function hashFinal(?string $ctx): string
    {
        if ($ctx === null) {
            return '';
        }
        $h = @unserialize(base64_decode($ctx), ['allowed_classes' => [\HashContext::class]]);
        return $h instanceof \HashContext ? hash_final($h) : '';
    }

    /** Housekeeping: forget uploads untouched for KEEP_DAYS (the state file and any local part). */
    public static function purge(): int
    {
        $n = 0;
        $limit = time() - self::KEEP_DAYS * 86400;
        foreach (glob(App::tmpDir() . '/uploads/*/*') ?: [] as $f) {
            if (@filemtime($f) < $limit && @unlink($f)) {
                $n++;
            }
        }
        foreach (glob(App::tmpDir() . '/uploads/*', GLOB_ONLYDIR) ?: [] as $d) {
            @rmdir($d);   // only when empty
        }
        return $n;
    }
}
