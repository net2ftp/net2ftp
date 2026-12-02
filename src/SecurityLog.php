<?php
declare(strict_types=1);

namespace Net2ftp;

/**
 * Security events (n2f_security_log): limits reached, blocks, private-network attempts, changed host keys,
 * mass uploads, admin logins and admin actions. Repeated identical events from one IP are written at most
 * 3 times a minute, so an attack can't flood the table.
 */
final class SecurityLog
{
    public const EVENTS = [
        'rate-limit' => 'Too many requests or logins (rate limiter)',
        'daily-limit' => 'Daily consumption limit reached',
        'blocked' => 'Request from a blocked IP or to a blocked server',
        'auto-block' => 'IP blocked automatically',
        'private-network' => 'Connection to a private/local address refused',
        'port' => 'Connection to a port that is not allowed',
        'host-key-changed' => 'SSH host key or certificate changed',
        'mass-upload' => 'Same file uploaded to many servers',
        'admin-login' => 'Administrator logged in',
        'admin-login-failed' => 'Failed administrator login',
        'admin-lockout' => 'Administrator login locked',
        'admin-denied' => 'Admin page opened from an address not allowed',
        'admin-action' => 'Administrator action',
    ];

    public static function event(string $event, string $severity, string $detail, string $server = '', string $username = ''): void
    {
        $ip = App::clientIp();
        if (!Limiter::hit('seclog:' . $event . ':' . $ip . ':' . $server, 60, 3)) {
            return;
        }
        $pdo = Db::get();
        if (!$pdo || !App::cfg('log_enabled', true)) {
            error_log("net2ftp security [$severity] $event $ip $server: $detail");
            return;
        }
        try {
            $pdo->prepare('INSERT INTO n2f_security_log (created_at, event, severity, remote_addr, server, username, detail) VALUES (?,?,?,?,?,?,?)')
                ->execute([date('Y-m-d H:i:s'), mb_substr($event, 0, 32), in_array($severity, ['info', 'warning', 'critical'], true) ? $severity : 'info',
                    $ip, mb_substr($server, 0, 255), mb_substr($username, 0, 255), mb_substr($detail, 0, 1024)]);
        } catch (\Throwable $e) {
            error_log("net2ftp security [$severity] $event $ip $server: $detail (not stored: " . $e->getMessage() . ')');
        }
    }
}
