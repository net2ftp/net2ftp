<?php
// net2ftp v2 — set up two-factor login for admin.php.
//
//   php bin/admin-2fa.php            create a new secret
//   php bin/admin-2fa.php 123456     check a code against the secret in config.php
//
// 1. Run it and add the secret to your authenticator app ("Enter a setup key", type: time-based),
//    or open the otpauth:// link on the phone that has the app.
// 2. Paste the secret into config.php:  'admin_totp_secret' => '…',
// 3. Check with:  php bin/admin-2fa.php <the 6-digit code shown by the app>

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require dirname(__DIR__) . '/src/bootstrap.php';

use Net2ftp\App;
use Net2ftp\Totp;

if (isset($argv[1])) {
    $secret = (string)App::cfg('admin_totp_secret', '');
    if ($secret === '') {
        fwrite(STDERR, "admin_totp_secret is empty in config.php.\n");
        exit(1);
    }
    $ok = hash_equals(Totp::code($secret, intdiv(time(), 30)), $argv[1])
        || hash_equals(Totp::code($secret, intdiv(time(), 30) - 1), $argv[1]);
    echo $ok ? "OK: the code matches. Two-factor login is ready.\n" : "The code does not match. Check the secret and the phone's clock.\n";
    exit($ok ? 0 : 1);
}

$secret = Totp::newSecret();
$host = gethostname() ?: 'server';
echo "Secret (setup key):  ", implode(' ', str_split($secret, 4)), "\n\n";
echo "Link for the authenticator app:\n  ", Totp::uri($secret, 'admin@' . $host), "\n\n";
echo "Add to config.php:\n  'admin_totp_secret' => '$secret',\n\n";
echo "Then check:  php bin/admin-2fa.php <6-digit code from the app>\n";
