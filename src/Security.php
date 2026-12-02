<?php
declare(strict_types=1);

namespace Net2ftp;

/** Server allow/deny lists, SSRF protection and brute-force throttling. */
final class Security
{
    /**
     * Validate a host:port the user wants to connect to. Throws UserError when not allowed.
     *
     * Returns the IP address that was checked when block_private_networks is on, else null. The caller keeps it
     * for the whole session and connects to that address only (see DriverFactory::make): otherwise a server name
     * whose DNS answer changes after login ("DNS rebinding") could lead later requests to a private address.
     */
    public static function checkServer(string $host, int $port): ?string
    {
        $host = strtolower(trim($host));
        if ($host === '' || strlen($host) > 253 || !preg_match('/^[a-z0-9.\-:\[\]_]+$/', $host)) {
            throw new UserError('Please enter a valid server name.');
        }
        if ($port < 1 || $port > 65535) {
            throw new UserError('Please enter a valid port number.');
        }
        $ports = (array)App::cfg('allowed_ports', []);
        if ($ports && !in_array($port, array_map('intval', $ports), true)) {
            SecurityLog::event('port', 'warning', "Connection to $host:$port refused (port not allowed)", $host);
            throw new UserError('Port {port} is not allowed on this installation.', 403, ['port' => $port]);
        }
        foreach ((array)App::cfg('banned_servers', []) as $pattern) {
            if (self::matches($host, (string)$pattern)) {
                throw new UserError('The server {host} is not allowed on this installation.', 403, ['host' => $host]);
            }
        }
        Blocks::checkServer($host);
        $allowed = (array)App::cfg('allowed_servers', []);
        if ($allowed) {
            $ok = false;
            foreach ($allowed as $pattern) {
                $ok = $ok || self::matches($host, (string)$pattern);
            }
            if (!$ok) {
                throw new UserError('The server {host} is not on the list of allowed servers.', 403, ['host' => $host]);
            }
        }
        if (App::cfg('block_private_networks', false)) {
            $bare = trim($host, '[]');
            $ips = filter_var($bare, FILTER_VALIDATE_IP) ? [$bare] : self::resolve($bare);
            if (!$ips) {
                throw new UserError('The server name {host} could not be resolved.', 400, ['host' => $host]);
            }
            $exceptions = self::privateExceptions();
            foreach ($ips as $ip) {
                if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)
                    && !self::isException($ip, $exceptions)) {
                    SecurityLog::event('private-network', 'warning', "Connection to $host ($ip) refused: private or local address", $host);
                    throw new UserError('Connections to private or local addresses ({ip}) are not allowed.', 403, ['ip' => $ip]);
                }
            }
            return self::preferIpv4($ips);
        }
        return null;
    }

    /** @param string[] $ips */
    private static function preferIpv4(array $ips): string
    {
        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                return $ip;
            }
        }
        return $ips[0];
    }

    /**
     * The private/local addresses that are allowed although block_private_networks is on
     * ('private_network_exceptions' in config.php): IP addresses, ranges (CIDR) and host names.
     * A host name stands for the addresses it resolves to, e.g. 'localhost' → 127.0.0.1 and ::1.
     * @return string[] IP addresses and CIDR ranges
     */
    private static function privateExceptions(): array
    {
        $out = [];
        foreach ((array)App::cfg('private_network_exceptions', []) as $entry) {
            $entry = strtolower(trim((string)$entry));
            if ($entry === '') {
                continue;
            }
            $bare = explode('/', trim($entry, '[]'), 2)[0];
            if (filter_var($bare, FILTER_VALIDATE_IP)) {
                $out[] = trim($entry, '[]');
            } elseif ($entry === 'localhost') {
                array_push($out, '127.0.0.0/8', '::1');   // resolvers differ in what they return for localhost
            } else {
                array_push($out, ...self::resolve($entry));
            }
        }
        return $out;
    }

    /** @param string[] $exceptions */
    private static function isException(string $ip, array $exceptions): bool
    {
        // an IPv4 address written as IPv6 (::ffff:127.0.0.1) is checked as IPv4
        if (preg_match('/^::ffff:(\d+\.\d+\.\d+\.\d+)$/i', $ip, $m)) {
            $ip = $m[1];
        }
        foreach ($exceptions as $rule) {
            if (Blocks::ipMatches($ip, $rule)) {
                return true;
            }
        }
        return false;
    }

    public static function throttleLogin(): void
    {
        $max = (int)App::cfg('login_max_failures', 8);
        if ($max > 0 && Logger::recentLoginFailures(App::clientIp()) >= $max) {
            throw new UserError('Too many failed login attempts from your address. Please wait a few minutes and try again.', 429);
        }
    }

    private static function matches(string $host, string $pattern): bool
    {
        $pattern = strtolower(trim($pattern));
        if ($pattern === '') {
            return false;
        }
        $re = '/^' . str_replace('\*', '.*', preg_quote($pattern, '/')) . '$/';
        return (bool)preg_match($re, $host);
    }

    /** @return string[] */
    private static function resolve(string $host): array
    {
        $ips = [];
        if (function_exists('dns_get_record')) {
            foreach ([DNS_A, DNS_AAAA] as $type) {
                try {
                    foreach (@dns_get_record($host, $type) ?: [] as $r) {
                        $ips[] = $r['ip'] ?? $r['ipv6'] ?? null;
                    }
                } catch (\Throwable) {
                }
            }
        }
        if (!$ips && function_exists('gethostbyname')) {
            $ip = gethostbyname($host);
            if ($ip !== $host) {
                $ips[] = $ip;
            }
        }
        return array_values(array_filter($ips));
    }
}
