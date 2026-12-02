#!/bin/sh
# net2ftp container start: prepare the storage volume, create the database tables, then start Apache.
set -e
cd /var/www/net2ftp

mkdir -p storage/tmp storage/shares storage/requests
[ -f storage/.htaccess ] || printf 'Require all denied\n' > storage/.htaccess
chown -R www-data:www-data storage

if [ -n "$N2F_DB_HOST" ]; then
    # wait for the database (up to 60 s), then create the tables (only those that don't exist yet)
    php -r '
        $c = require "config.php"; $db = $c["db"]; $last = "";
        for ($i = 0; $i < 30; $i++) {
            try {
                $pdo = new PDO($db["dsn"], $db["user"], $db["password"], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                $pdo->exec(file_get_contents("sql/schema.sql"));
                $n = $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name LIKE \"n2f\\_%\"")->fetchColumn();
                fwrite(STDOUT, "net2ftp: database ready ($n tables)\n");
                exit(0);
            } catch (Throwable $e) { $last = $e->getMessage(); sleep(2); }
        }
        fwrite(STDERR, "net2ftp: database not reachable, running without logs: $last\n");
    '
fi

exec "$@"
