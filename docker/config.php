<?php
/**
 * net2ftp in Docker: the settings of config.sample.php, adjusted by N2F_* environment variables.
 * For anything not covered here, mount a file at /config/config.php that returns an array with only the
 * settings you want to change, e.g.  <?php return ['daily_limits' => ['ip_bytes' => 0]];
 */
$c = require __DIR__ . '/config.sample.php';

$env = static function (string $name, $default = null) {
    $v = getenv($name);
    return $v === false || $v === '' ? $default : $v;
};
$bool = static fn(string $name, bool $default): bool =>
    filter_var($env($name, $default ? 'true' : 'false'), FILTER_VALIDATE_BOOLEAN);
$list = static fn(string $name, array $default): array =>
    $env($name) === null ? $default : array_values(array_filter(array_map('trim', explode(',', (string)$env($name))), 'strlen'));

// database (MySQL / MariaDB) for the logs, limits and admin page; without N2F_DB_HOST net2ftp runs without one
$host = $env('N2F_DB_HOST');
$c['db'] = $host === null ? ['dsn' => '', 'user' => '', 'password' => ''] : [
    'dsn'      => sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, (int)$env('N2F_DB_PORT', 3306), $env('N2F_DB_NAME', 'net2ftp')),
    'user'     => $env('N2F_DB_USER', 'net2ftp'),
    'password' => $env('N2F_DB_PASSWORD', ''),
];

$c['app_name']   = $env('N2F_APP_NAME', $c['app_name']);
$c['timezone']   = $env('N2F_TIMEZONE', getenv('TZ') ?: 'UTC');
$c['base_url']   = $env('N2F_BASE_URL', '');
$c['protocols']  = $list('N2F_PROTOCOLS', $c['protocols']);
$c['secret_key'] = $env('N2F_SECRET_KEY', '');          // empty: created once in storage/secret.key (keep the volume)
$c['admin_password_hash'] = $env('N2F_ADMIN_PASSWORD_HASH', '');
$c['admin_totp_secret']   = $env('N2F_ADMIN_TOTP_SECRET', '');
$c['admin_allowed_ips']   = $list('N2F_ADMIN_ALLOWED_IPS', []);
$c['trusted_proxies']     = $list('N2F_TRUSTED_PROXIES', []);
$c['block_private_networks']     = $bool('N2F_BLOCK_PRIVATE_NETWORKS', true);
$c['private_network_exceptions'] = $list('N2F_PRIVATE_NETWORK_EXCEPTIONS', $c['private_network_exceptions']);
$c['allowed_servers'] = $list('N2F_ALLOWED_SERVERS', []);
$c['banned_servers']  = $list('N2F_BANNED_SERVERS', []);
$c['allowed_ports']   = array_map('intval', $list('N2F_ALLOWED_PORTS', $c['allowed_ports']));
$c['max_upload_bytes'] = (int)$env('N2F_MAX_UPLOAD_BYTES', $c['max_upload_bytes']);
$c['ssh_exec_enabled'] = $bool('N2F_SSH_EXEC', true);

// daily data limits per IP address and per server (in MB; 0 = no limit)
foreach (['ip_bytes' => 'N2F_DAILY_MB_PER_IP', 'server_bytes' => 'N2F_DAILY_MB_PER_SERVER'] as $k => $name) {
    if ($env($name) !== null) {
        $c['daily_limits'][$k] = (int)$env($name) * 1024 * 1024;
    }
}

// a private installation needs no cookie banner and no legal page templates; a public one should turn them on
$c['cookie_banner']['enabled'] = $bool('N2F_COOKIE_BANNER', false);
$c['site']['pages']    = $bool('N2F_SITE_PAGES', false);
$c['site']['base_url'] = $c['base_url'];
foreach (['operator', 'address', 'email', 'abuse_email', 'privacy_email', 'jurisdiction', 'authority', 'notify_email'] as $k) {
    $c['site'][$k] = $env('N2F_SITE_' . strtoupper($k), $c['site'][$k]);
}

// the folders below storage/ (one volume)
$c['tmp_dir']               = __DIR__ . '/storage/tmp';
$c['shares']['dir']         = __DIR__ . '/storage/shares';
$c['site']['requests_dir']  = __DIR__ . '/storage/requests';
$c['shares']['enabled']     = $bool('N2F_SHARES', true);

// your own overrides
if (is_file('/config/config.php')) {
    $own = require '/config/config.php';
    if (is_array($own)) {
        $c = array_replace_recursive($c, $own);
    }
}
return $c;
