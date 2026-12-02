<?php
declare(strict_types=1);

namespace Net2ftp;

/**
 * "Remember this connection": server name, user name and password stored in a cookie — only when the
 * visitor allowed "Preferences" cookies in the cookie banner.
 *
 * The cookie is encrypted with the installation's secret key and is HttpOnly, Secure (on HTTPS) and
 * SameSite=Strict: JavaScript cannot read it, and the password is never sent back to the browser.
 * When the user picks a remembered connection, the browser sends only its id and the server fills in
 * the password itself.
 */
final class SavedConnections
{
    public const COOKIE = 'n2f_saved';
    public const CONSENT_COOKIE = 'n2f_consent';

    /** Fields kept per connection. SSH private keys are deliberately not stored (too large, too sensitive). */
    private const FIELDS = ['protocol', 'host', 'port', 'username', 'password', 'passive', 'ssl', 'initialDir',
        'accessKey', 'secretKey', 'region', 'bucket', 'endpoint'];
    private const SECRETS = ['password', 'secretKey'];

    /** The visitor's cookie choices (set by the banner in the browser). */
    public static function consent(): array
    {
        $c = json_decode((string)($_COOKIE[App::cookie(self::CONSENT_COOKIE)] ?? ''), true);
        return is_array($c) ? $c : [];
    }

    public static function allowed(): bool
    {
        return !empty(self::consent()['preferences']);
    }

    /** @return array<int,array> full entries including secrets (server-side only) */
    public static function all(): array
    {
        if (!self::allowed() || empty($_COOKIE[App::cookie(self::COOKIE)])) {
            return [];
        }
        $json = Session::open((string)$_COOKIE[App::cookie(self::COOKIE)]);
        $list = $json === null ? null : json_decode($json, true);
        return is_array($list) ? array_values(array_filter($list, 'is_array')) : [];
    }

    public static function find(string $id): ?array
    {
        foreach (self::all() as $e) {
            if (($e['id'] ?? '') === $id) {
                return $e;
            }
        }
        return null;
    }

    /** What the login screen may see: everything except the secrets. */
    public static function publicList(): array
    {
        return array_map(static function (array $e): array {
            $pub = array_diff_key($e, array_flip(self::SECRETS));
            $pub['hasSecret'] = ($e['password'] ?? '') !== '' || ($e['secretKey'] ?? '') !== '';
            return $pub;
        }, self::all());
    }

    /** Add or update a connection after a successful login. */
    public static function remember(array $params, array $meta): void
    {
        if (!self::allowed()) {
            return;
        }
        $entry = ['label' => (string)($meta['label'] ?? ''), 'savedAt' => time()];
        foreach (self::FIELDS as $f) {
            if (isset($params[$f]) && $params[$f] !== '') {
                $entry[$f] = $params[$f];
            }
        }
        $entry['id'] = self::idFor($entry);
        // keep the last folder visited, unless the user typed another initial folder this time
        $old = self::find($entry['id']);
        if ($old && isset($old['lastDir']) && ($old['initialDir'] ?? '') === ($entry['initialDir'] ?? '')) {
            $entry['lastDir'] = $old['lastDir'];
        }
        $list = array_values(array_filter(self::all(), static fn($e) => ($e['id'] ?? '') !== $entry['id']));
        array_unshift($list, $entry);
        self::write(array_slice($list, 0, max(1, (int)App::cfg('remember_max', 5))));
    }

    /**
     * Remember the folder the user is working in, for the remembered connection of the current session
     * (if there is one): the next login from the server list opens this folder.
     */
    public static function setLastDir(array $params, string $dir): void
    {
        if (!self::allowed() || $dir === '' || strlen($dir) > 1024) {
            return;
        }
        $id = self::idFor($params);
        $list = self::all();
        foreach ($list as $i => $e) {
            if (($e['id'] ?? '') === $id) {
                if (($e['lastDir'] ?? '') === $dir) {
                    return;   // unchanged: no new cookie
                }
                $list[$i]['lastDir'] = $dir;
                self::write($list);
                return;
            }
        }
    }

    /** Forget one connection, or all of them when $id is null. */
    public static function forget(?string $id): void
    {
        if ($id === null) {
            self::write([]);
            return;
        }
        self::write(array_values(array_filter(self::all(), static fn($e) => ($e['id'] ?? '') !== $id)));
    }

    /** Fill an empty password / secret key in the login form from the remembered connection. */
    public static function fillSecrets(array $in): array
    {
        $id = (string)($in['savedId'] ?? '');
        if ($id === '' || !($saved = self::find($id)) || ($saved['protocol'] ?? '') !== ($in['protocol'] ?? '')) {
            return $in;
        }
        // The stored secret is only used for exactly the server + account it was saved for.
        $same = ($in['protocol'] ?? '') === 's3'
            ? trim((string)($in['accessKey'] ?? '')) === (string)($saved['accessKey'] ?? '')
                && rtrim(trim((string)($in['endpoint'] ?? '')), '/') === rtrim((string)($saved['endpoint'] ?? ''), '/')
            : strcasecmp(trim((string)($in['host'] ?? '')), (string)($saved['host'] ?? '')) === 0
                && (string)($in['username'] ?? '') === (string)($saved['username'] ?? '')
                && ((int)($in['port'] ?? 0) ?: (int)($saved['port'] ?? 0)) === (int)($saved['port'] ?? 0);
        if (!$same) {
            return $in;
        }
        foreach (self::SECRETS as $k) {
            if ((string)($in[$k] ?? '') === '' && isset($saved[$k])) {
                $in[$k] = $saved[$k];
            }
        }
        return $in;
    }

    private static function idFor(array $e): string
    {
        $key = $e['protocol'] === 's3'
            ? 's3|' . ($e['accessKey'] ?? '') . '|' . ($e['endpoint'] ?? '') . '|' . ($e['region'] ?? '') . '|' . ($e['bucket'] ?? '')
            : $e['protocol'] . '|' . strtolower($e['host'] ?? '') . '|' . ($e['port'] ?? '') . '|' . ($e['username'] ?? '');
        return substr(hash('sha256', $key), 0, 16);
    }

    private static function write(array $list): void
    {
        $opts = App::cookieOptions(['httponly' => true]);
        if (!$list) {
            setcookie(App::cookie(self::COOKIE), '', ['expires' => time() - 3600] + $opts);
            unset($_COOKIE[App::cookie(self::COOKIE)]);
            return;
        }
        // Browsers drop cookies larger than ~4 KB: keep the newest entries that fit.
        do {
            $value = Session::seal(json_encode($list, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            if (strlen(rawurlencode($value)) <= 3800 || count($list) <= 1) {
                break;
            }
            array_pop($list);
        } while (true);
        if (strlen(rawurlencode($value)) > 3800) {
            return; // a single entry is too big (very long password?) — do not store it
        }
        $days = max(1, (int)App::cfg('remember_days', 30));
        setcookie(App::cookie(self::COOKIE), $value, ['expires' => time() + $days * 86400] + $opts);
        $_COOKIE[App::cookie(self::COOKIE)] = $value;
    }
}
