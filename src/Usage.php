<?php
declare(strict_types=1);

namespace Net2ftp;

/**
 * Consumption per day, per IP address (n2f_usage_ip) and per FTP/SSH/S3 server (n2f_usage_server),
 * and the daily limits checked against them before every action.
 *
 * Each request adds its numbers with one "insert or add" statement per table at the end of the request,
 * so checking a limit is a single primary-key lookup however big the access log grows.
 * Without a database (or before sql/upgrade-2.3.sql has been run) consumption is not counted and the daily
 * limits are not applied; the file-based rate limiter (Limiter) still protects the server.
 */
final class Usage
{
    public const SHARES = '(share links)';

    /** @var array{ip:string,server:string,requests:int,logins:int,bytes:int,ms:int,errors:int,refused:int}|null */
    private static ?array $pending = null;
    private static float $t0 = 0.0;
    private static bool $tablesMissing = false;
    /** Bytes of this request already in the tables through reservations: [day => [table => [key => bytes]]]. */
    private static array $counted = [];

    private static function limit(string $key, int $default): int
    {
        return (int)(((array)App::cfg('daily_limits', []))[$key] ?? $default);
    }

    /** Start counting a request. $server may be set later with server(). */
    public static function begin(string $server = ''): void
    {
        self::$t0 = microtime(true);
        self::$pending = ['ip' => App::clientIp(), 'server' => $server, 'requests' => 1, 'logins' => 0,
            'bytes' => 0, 'ms' => 0, 'errors' => 0, 'refused' => 0];
        register_shutdown_function([self::class, 'flush']);
    }

    public static function server(string $server): void
    {
        if (self::$pending !== null) {
            self::$pending['server'] = strtolower($server);
        }
    }

    public static function add(string $what, int $n = 1): void
    {
        if (self::$pending !== null && isset(self::$pending[$what])) {
            self::$pending[$what] += max(0, $n);
        }
    }

    /** Write the request's numbers (called automatically at the end of the request). */
    public static function flush(): void
    {
        if (self::$pending === null || self::$tablesMissing) {
            return;
        }
        $p = self::$pending;
        self::$pending = null;
        $p['ms'] = (int)round((microtime(true) - self::$t0) * 1000);
        $pdo = Db::get();
        if (!$pdo || !App::cfg('log_enabled', true)) {
            return;
        }
        $day = date('Y-m-d');
        $cols = ['requests', 'logins', 'bytes', 'ms', 'errors', 'refused'];
        $counted = self::$counted;
        self::$counted = [];
        try {
            foreach (['n2f_usage_ip' => ['ip', $p['ip']], 'n2f_usage_server' => ['server', $p['server']]] as $table => [$col, $key]) {
                // bytes reserved by ensureFits() are already in the table: write only the difference to what was
                // really sent (less than reserved, e.g. a cancelled download: give the rest back)
                $lkey = strtolower($key);
                $already = (int)($counted[$day][$table][$lkey] ?? 0);
                unset($counted[$day][$table][$lkey]);
                if ($key === '') {
                    continue;
                }
                $vals = array_map(static fn($c) => $c === 'bytes' ? max(0, $p['bytes'] - $already) : $p[$c], $cols);
                if (Db::isMysql()) {
                    $sql = "INSERT INTO $table (day, $col, " . implode(', ', $cols) . ') VALUES (?, ?' . str_repeat(', ?', count($cols)) . ')'
                        . ' ON DUPLICATE KEY UPDATE ' . implode(', ', array_map(static fn($c) => "$c = $c + VALUES($c)", $cols));
                } else {
                    $sql = "INSERT INTO $table (day, $col, " . implode(', ', $cols) . ') VALUES (?, ?' . str_repeat(', ?', count($cols)) . ')'
                        . " ON CONFLICT(day, $col) DO UPDATE SET " . implode(', ', array_map(static fn($c) => "$c = $c + excluded.$c", $cols));
                }
                $pdo->prepare($sql)->execute(array_merge([$day, mb_substr($key, 0, $col === 'ip' ? 45 : 255)], $vals));
                if ($already > $p['bytes']) {
                    self::undo($pdo, [[$table, $col, $lkey]], $day, $already - $p['bytes']);
                }
            }
            // reservations that no sent bytes of this request stand for (another key, or made before midnight)
            foreach ($counted as $d => $tables) {
                foreach ($tables as $table => $keys) {
                    foreach ($keys as $k => $n) {
                        self::undo($pdo, [[$table, $table === 'n2f_usage_ip' ? 'ip' : 'server', (string)$k]], (string)$d, (int)$n);
                    }
                }
            }
        } catch (\Throwable $e) {
            self::missing($e);
        }
    }

    /**
     * Refuse the request when today's consumption of this IP or server is over the daily limit.
     * Throws UserError 429 (and records a security event once per day and key).
     */
    public static function check(string $server = ''): void
    {
        $pdo = Db::get();
        if (!$pdo || self::$tablesMissing) {
            return;
        }
        $day = date('Y-m-d');
        $checks = [
            ['n2f_usage_ip', 'ip', App::clientIp(), self::limit('ip_bytes', 2 << 30), self::limit('ip_seconds', 3600), 'your address'],
            ['n2f_usage_server', 'server', strtolower($server), self::limit('server_bytes', 10 << 30), self::limit('server_seconds', 14400), 'this server'],
        ];
        try {
            foreach ($checks as [$table, $col, $key, $maxBytes, $maxSeconds, $who]) {
                if ($key === '' || ($maxBytes <= 0 && $maxSeconds <= 0)) {
                    continue;
                }
                $st = $pdo->prepare("SELECT bytes, ms FROM $table WHERE day = ? AND $col = ?");
                $st->execute([$day, $key]);
                $row = $st->fetch();
                if (!$row) {
                    continue;
                }
                $overBytes = $maxBytes > 0 && (int)$row['bytes'] >= $maxBytes;
                $overTime = $maxSeconds > 0 && (int)$row['ms'] >= $maxSeconds * 1000;
                if ($overBytes || $overTime) {
                    if (Limiter::hit('daily-limit-event:' . $col . ':' . $key . ':' . $day, 86400, 1)) {
                        SecurityLog::event('daily-limit', 'warning', ($col === 'ip' ? 'IP' : 'Server') . " $key reached the daily limit: "
                            . FileOps::human((int)$row['bytes']) . ', ' . round($row['ms'] / 60000) . ' min server time', $col === 'server' ? $key : '');
                    }
                    $what = $overBytes ? I18n::t('data transfer ({size})', ['size' => FileOps::human($maxBytes)])
                        : I18n::t('server time ({min} minutes)', ['min' => (int)round($maxSeconds / 60)]);
                    if ($col === 'ip') {
                        throw new UserError('Your address has reached today’s limit for {what}. The limit is reset at midnight (server time).', 429, ['what' => $what]);
                    }
                    throw new UserError('This server has reached today’s limit for {what} on this site. The limit is reset at midnight (server time).', 429, ['what' => $what]);
                }
            }
        } catch (UserError $e) {
            throw $e;
        } catch (\Throwable $e) {
            self::missing($e);
        }
    }

    /** True when a daily data limit applies (database available, and a byte limit for IPs or servers set). */
    public static function bytesLimited(): bool
    {
        return Db::get() !== null && !self::$tablesMissing && (self::limit('ip_bytes', 2 << 30) > 0 || self::limit('server_bytes', 10 << 30) > 0);
    }

    /**
     * Refuse a transfer of $bytes that doesn't fit in what is left of today's data limit of this IP or this server,
     * and otherwise RESERVE it: the bytes are added to today's consumption right away, before anything is sent.
     * check() runs before every request, but a download is one long request and a copy job checks only between
     * its steps: without this, one big file or folder could run far past the limit. Without the reservation,
     * several transfers started at the same time would each see the same unused limit (bytes are otherwise
     * written only when a request ends).
     *
     * The reservation is added first and checked after, so two transfers starting at the same moment can never
     * both slip through. At the end of the request flush() replaces it by what was really sent (a cancelled
     * download only counts its sent part). A copy job keeps its reservation across its steps (detach()).
     * $what: 'file' (a single download) or 'selection' (a zip download, a copy) — only the wording differs.
     * Returns the reservation (null when no limit applies).
     */
    public static function ensureFits(int $bytes, string $server, string $what = 'selection'): ?array
    {
        $pdo = Db::get();
        if ($bytes <= 0 || !$pdo || self::$tablesMissing || !App::cfg('log_enabled', true)) {
            return null;
        }
        $day = date('Y-m-d');
        $checks = [
            ['n2f_usage_ip', 'ip', strtolower(App::clientIp()), self::limit('ip_bytes', 2 << 30)],
            ['n2f_usage_server', 'server', strtolower($server), self::limit('server_bytes', 10 << 30)],
        ];
        $held = [];
        foreach ($checks as [$table, $col, $key, $max]) {
            if ($key === '' || $max <= 0) {
                continue;
            }
            // this request's own bytes that are not in the table yet
            $own = max(0, (int)(self::$pending['bytes'] ?? 0) - self::countedFor($table, $key, $day));
            try {
                self::addBytes($pdo, $table, $col, $day, $key, $bytes);
                $st = $pdo->prepare("SELECT bytes FROM $table WHERE day = ? AND $col = ?");
                $st->execute([$day, $key]);
                $total = (int)($st->fetchColumn() ?: 0);
            } catch (\Throwable $e) {
                self::undo($pdo, $held, $day, $bytes);
                self::missing($e);
                return null;
            }
            if ($total + $own <= $max) {
                $held[] = [$table, $col, $key];
                continue;
            }
            $held[] = [$table, $col, $key];
            self::undo($pdo, $held, $day, $bytes);
            $left = max(0, $max - ($total - $bytes) - $own);
            $p = ['size' => FileOps::human($bytes), 'left' => FileOps::human($left)];
            $file = $what === 'file';
            if ($col === 'ip') {
                throw new UserError($file ? 'This file ({size}) is larger than what is left of today’s data limit for your address ({left}). The limit is reset at midnight (server time).' : 'This selection ({size}) is larger than what is left of today’s data limit for your address ({left}). The limit is reset at midnight (server time).', 429, $p);
            }
            throw new UserError($file ? 'This file ({size}) is larger than what is left of today’s data limit for this server on this site ({left}). The limit is reset at midnight (server time).' : 'This selection ({size}) is larger than what is left of today’s data limit for this server on this site ({left}). The limit is reset at midnight (server time).', 429, $p);
        }
        if (!$held) {
            return null;
        }
        if (self::$pending === null) {
            self::undo($pdo, $held, $day, $bytes);  // not a counted request (no flush() to settle it): check only
            return null;
        }
        $hold =['day' => $day, 'keys' => $held, 'bytes' => $bytes];
        self::alreadyCounted($hold, $bytes);
        return $hold;
    }

    /**
     * The reservation $hold is no longer this request's: a copy job keeps it across its steps (each step calls
     * alreadyCounted() for what it copied, and release() for the rest when the job ends).
     */
    public static function detach(?array $hold): void
    {
        if ($hold) {
            foreach ($hold['keys'] as [$table, , $key]) {
                if (isset(self::$counted[$hold['day']][$table][$key])) {
                    self::$counted[$hold['day']][$table][$key] = max(0, self::$counted[$hold['day']][$table][$key] - (int)$hold['bytes']);
                }
            }
        }
    }

    /** $n bytes of this request are already in the tables (part of the reservation $hold): flush() leaves them out. */
    public static function alreadyCounted(array $hold, int $n): void
    {
        foreach ($hold['keys'] as [$table, , $key]) {
            self::$counted[$hold['day']][$table][$key] = (self::$counted[$hold['day']][$table][$key] ?? 0) + max(0, $n);
        }
    }

    /** Give back $n unused bytes of the reservation $hold (a copy job that ended, was cancelled or failed). */
    public static function release(array $hold, int $n): void
    {
        $pdo = Db::get();
        if ($n > 0 && $pdo && !self::$tablesMissing) {
            try {
                self::undo($pdo, $hold['keys'], (string)$hold['day'], $n);
            } catch (\Throwable $e) {
                self::missing($e);
            }
        }
    }

    private static function countedFor(string $table, string $key, string $day): int
    {
        return (int)(self::$counted[$day][$table][$key] ?? 0);
    }

    private static function addBytes(\PDO $pdo, string $table, string $col, string $day, string $key, int $n): void
    {
        $sql = "INSERT INTO $table (day, $col, bytes) VALUES (?, ?, ?) "
            . (Db::isMysql() ? 'ON DUPLICATE KEY UPDATE bytes = bytes + VALUES(bytes)' : "ON CONFLICT(day, $col) DO UPDATE SET bytes = bytes + excluded.bytes");
        $pdo->prepare($sql)->execute([$day, mb_substr($key, 0, $col === 'ip' ? 45 : 255), $n]);
    }

    /** Take $n bytes off each row of $keys ([table, col, key]), never below 0. */
    private static function undo(\PDO $pdo, array $keys, string $day, int $n): void
    {
        foreach ($keys as [$table, $col, $key]) {
            $pdo->prepare("UPDATE $table SET bytes = CASE WHEN bytes > ? THEN bytes - ? ELSE 0 END WHERE day = ? AND $col = ?")
                ->execute([$n, $n, $day, $key]);
        }
    }

    /** Today's consumption of one IP (for the admin page and tests). */
    public static function today(string $col, string $key): array
    {
        $pdo = Db::get();
        if (!$pdo) {
            return [];
        }
        try {
            $table = $col === 'ip' ? 'n2f_usage_ip' : 'n2f_usage_server';
            $st = $pdo->prepare("SELECT * FROM $table WHERE day = ? AND " . ($col === 'ip' ? 'ip' : 'server') . ' = ?');
            $st->execute([date('Y-m-d'), $key]);
            return $st->fetch() ?: [];
        } catch (\Throwable) {
            return [];
        }
    }

    public static function limits(): array
    {
        return ['ip_bytes' => self::limit('ip_bytes', 2 << 30), 'ip_seconds' => self::limit('ip_seconds', 3600),
            'server_bytes' => self::limit('server_bytes', 10 << 30), 'server_seconds' => self::limit('server_seconds', 14400)];
    }

    /** A missing table (database not upgraded yet) disables the feature for this request, logged once. */
    private static function missing(\Throwable $e): void
    {
        self::$tablesMissing = true;
        static $logged = false;
        if (!$logged) {
            $logged = true;
            error_log('net2ftp: consumption log unavailable (run sql/upgrade-2.3.sql and sql/schema.sql?): ' . $e->getMessage());
        }
    }
}
