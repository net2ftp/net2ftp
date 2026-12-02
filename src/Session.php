<?php
declare(strict_types=1);

namespace Net2ftp;

/**
 * PHP session wrapper. Remote-server credentials are stored encrypted (libsodium secretbox)
 * so that a leaked session file does not reveal passwords or keys.
 * The session is closed right after reading, so parallel requests (uploads, prefetch) never block each other.
 */
final class Session
{
    private static bool $started = false;

    /** @param string $name cookie name: the admin panel uses its own session ("N2FADMIN"), separate from the app's */
    public static function start(string $name = 'N2FSESSID'): void
    {
        if (self::$started) {
            return;
        }
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        session_name(App::cookie($name));      // per installation, see App::cookie()
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => App::basePath(),
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        App::ini('session.use_strict_mode', '1');
        App::ini('session.gc_maxlifetime', (string)max(1800, (int)App::cfg('session_timeout', 1800)));
        try {
            $ok = session_start();
        } catch (\Throwable $e) {
            error_log('net2ftp: session_start failed: ' . $e->getMessage());
            $ok = false;
        }
        if (!$ok) {
            throw new UserError('net2ftp requires working PHP sessions, but the session storage (session.save_path) is not writable or not available. Please contact the administrator.', 503);
        }
        self::$started = true;

        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        $timeout = (int)App::cfg('session_timeout', 1800);
        if (!empty($_SESSION['conn']) && isset($_SESSION['last_seen']) && time() - $_SESSION['last_seen'] > $timeout) {
            unset($_SESSION['conn'], $_SESSION['conn_meta']);
            $_SESSION['expired'] = true;
        }
        $_SESSION['last_seen'] = time();
    }

    /** Release the session lock (call as soon as no more writes are needed). */
    public static function release(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
    }

    public static function csrf(): string
    {
        return (string)($_SESSION['csrf'] ?? '');
    }

    public static function checkCsrf(?string $token): void
    {
        if (!$token || !hash_equals(self::csrf(), $token)) {
            throw new UserError('Your session has expired. Please reload the page.', 419);
        }
    }

    public static function storeConnection(array $params, array $meta): void
    {
        session_regenerate_id(true);
        $_SESSION['conn'] = self::encrypt(json_encode($params, JSON_THROW_ON_ERROR));
        $_SESSION['conn_meta'] = $meta;   // non-secret: protocol, server, user, home…
        unset($_SESSION['expired']);
    }

    public static function connection(): ?array
    {
        if (empty($_SESSION['conn'])) {
            return null;
        }
        $json = self::decrypt((string)$_SESSION['conn']);
        return $json === null ? null : json_decode($json, true);
    }

    public static function meta(): array
    {
        return (array)($_SESSION['conn_meta'] ?? []);
    }

    public static function clearConnection(): void
    {
        unset($_SESSION['conn'], $_SESSION['conn_meta']);
        session_regenerate_id(true);
    }

    // ---- crypto ----

    /** Encrypt data with the installation's secret key (used for the remembered-connections cookie). */
    public static function seal(string $plain): string
    {
        return self::encrypt($plain);
    }

    public static function open(string $blob): ?string
    {
        return self::decrypt($blob);
    }

    /** Keyed hash with the installation's secret (share owners, share password cookies). */
    public static function mac(string $data): string
    {
        return hash_hmac('sha256', $data, self::key());
    }

    public static function isHttps(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    }

    private static function key(): string
    {
        static $key = null;
        if ($key !== null) {
            return $key;
        }
        $cfg = (string)App::cfg('secret_key', '');
        if ($cfg !== '') {
            $raw = base64_decode($cfg, true);
            if ($raw === false || strlen($raw) !== 32) {
                throw new \RuntimeException('config secret_key must be 32 random bytes, base64-encoded.');
            }
            return $key = $raw;
        }
        $file = N2F_ROOT . '/storage/secret.key';
        if (is_file($file)) {
            $raw = base64_decode(trim((string)file_get_contents($file)), true);
            if ($raw !== false && strlen($raw) === 32) {
                return $key = $raw;
            }
        }
        $raw = random_bytes(32);
        if (@file_put_contents($file, base64_encode($raw), LOCK_EX) === false) {
            throw new \RuntimeException('Cannot write storage/secret.key — make storage/ writable or set secret_key in config.php.');
        }
        @chmod($file, 0600);
        return $key = $raw;
    }

    // libsodium (XSalsa20-Poly1305) when available, otherwise OpenSSL AES-256-GCM.
    private static function encrypt(string $plain): string
    {
        if (function_exists('sodium_crypto_secretbox')) {
            $nonce = random_bytes(24);
            return 's:' . base64_encode($nonce . sodium_crypto_secretbox($plain, $nonce, self::key()));
        }
        $iv = random_bytes(12);
        $tag = '';
        $ct = openssl_encrypt($plain, 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, $iv, $tag);
        return 'o:' . base64_encode($iv . $tag . $ct);
    }

    private static function decrypt(string $blob): ?string
    {
        $type = substr($blob, 0, 2);
        $raw = base64_decode(substr($blob, 2), true);
        if ($raw === false) {
            return null;
        }
        if ($type === 's:' && function_exists('sodium_crypto_secretbox_open') && strlen($raw) > 24) {
            $plain = sodium_crypto_secretbox_open(substr($raw, 24), substr($raw, 0, 24), self::key());
            return $plain === false ? null : $plain;
        }
        if ($type === 'o:' && function_exists('openssl_decrypt') && strlen($raw) > 28) {
            $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
            return $plain === false ? null : $plain;
        }
        return null; // unknown format or extension removed since login: user simply logs in again
    }
}
