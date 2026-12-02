<?php
// net2ftp v2 — cleanup job for cron / systemd timers.
//
//   crontab -u www-data -e
//   17 * * * *  php /var/www/net2ftp-v2/bin/cleanup.php --quiet
//
// Run it as the web server's user (www-data), so it can delete the files the web server created.
// With a cron job, set 'housekeeping' => ['mode' => 'cron'] in config.php so that web requests never do it.

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require dirname(__DIR__) . '/src/bootstrap.php';

$quiet = in_array('--quiet', $argv, true);
$r = Net2ftp\Housekeeping::run(true);
if (!$r['ran']) {
    fwrite(STDERR, "Cleanup is already running (lock held), nothing done.\n");
    exit(0);
}
$rep = $r['report'];
if (!$quiet) {
    echo json_encode($rep, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
}
exit($rep['errors'] ? 1 : 0);
