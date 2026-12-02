<?php
/*
 * net2ftp v2 — command-line requirements check.
 *   php bin/check.php
 * Note: the command-line PHP may use a different php.ini than Apache. The authoritative check is
 * the "System check" tab of admin.php, which runs inside the web server.
 */
require dirname(__DIR__) . '/src/preflight.php';
n2f_preflight('cli');
require dirname(__DIR__) . '/src/bootstrap.php';

$r = Net2ftp\Requirements::report(true);
echo Net2ftp\Requirements::environment(), PHP_EOL;
$icon = ['ok' => "\033[32m OK  \033[0m", 'warn' => "\033[33mWARN \033[0m", 'error' => "\033[31mERROR\033[0m"];
$group = '';
foreach ($r['checks'] as $c) {
    if ($c['group'] !== $group) {
        $group = $c['group'];
        echo PHP_EOL, $group, PHP_EOL;
    }
    printf("  %s %-32s %s\n", $icon[$c['status']], $c['name'], $c['detail']);
}
echo PHP_EOL;
if ($r['fatal']) {
    echo "net2ftp cannot work until these are fixed:\n  - ", implode("\n  - ", $r['fatal']), PHP_EOL;
    exit(1);
}
echo "net2ftp can run.", PHP_EOL;
exit(0);
