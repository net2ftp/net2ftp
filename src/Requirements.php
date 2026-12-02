<?php
declare(strict_types=1);

namespace Net2ftp;

/**
 * Detects which PHP extensions, functions, folders and services are available, and decides what
 * net2ftp can still do. Three levels:
 *   - fatal:     net2ftp cannot work at all (shown instead of the login form)
 *   - protocols / features: only that protocol or feature is switched off, with a message
 *   - warnings:  works, but slower or with reduced functionality (admin page / CLI only)
 */
final class Requirements
{
    private static ?array $report = null;

    /** Standard end-user message. */
    /**
     * Message for an extension whose functions are not available. Distinguishes the four real-world cases,
     * because they need different fixes: not installed / installed but not enabled / enabled but PHP could
     * not load it (on Windows usually a helper DLL Apache cannot find) / loaded but its functions disabled.
     */
    public static function missing(string $what, string $kind = 'the PHP extension'): string
    {
        $d = self::diagnoseExtension($what);
        $msg = match ($d['state']) {
            'disabled'    => I18n::t('net2ftp requires the PHP function "{name}" but it is disabled on this server (disable_functions in php.ini). Please contact the administrator.', ['name' => $d['function'] ?? $what]),
            'load-failed' => I18n::t('net2ftp requires the PHP extension "{name}". It is enabled in php.ini, but PHP could not load it. Please contact the administrator.', ['name' => $what]),
            'not-enabled' => I18n::t('net2ftp requires the PHP extension "{name}". It is installed but not enabled in php.ini. Please contact the administrator.', ['name' => $what]),
            default       => I18n::t('net2ftp requires the PHP extension "{name}" but it is not installed. Please contact the administrator.', ['name' => $what]),
        };
        if ($d['state'] !== 'not-installed') {
            $msg .= ' ' . I18n::t('Details: admin.php → System check.');
            error_log("net2ftp: extension $what: {$d['state']} — {$d['detail']}");
        }
        return $msg;
    }

    /** Functions/classes that prove an extension works. */
    private const PROBES = [
        'curl' => 'curl_exec', 'ftp' => 'ftp_connect', 'zip' => 'ZipArchive', 'sodium' => 'sodium_crypto_secretbox',
        'simplexml' => 'simplexml_load_string', 'pdo' => 'PDO', 'session' => 'session_start', 'filter' => 'filter_var',
        'mbstring' => 'mb_strlen', 'openssl' => 'openssl_encrypt', 'fileinfo' => 'finfo_open', 'phar' => 'PharData',
        'zlib' => 'gzopen', 'bz2' => 'bzopen',
    ];

    /**
     * @return array{state:string,detail:string,function?:string}
     *   state: ok | disabled | load-failed | not-enabled | not-installed
     */
    public static function diagnoseExtension(string $ext): array
    {
        $probe = self::PROBES[$ext] ?? null;
        $works = $probe === null ? extension_loaded($ext) : (preg_match("/^[A-Z]/", $probe) ? class_exists($probe) : function_exists($probe));
        if ($works) {
            return ['state' => 'ok', 'detail' => ''];
        }
        if (extension_loaded($ext)) {
            $fn = $probe ?? $ext;
            foreach ((array)explode(',', (string)ini_get('disable_functions')) as $f) {
                if (str_starts_with(trim($f), $ext . '_')) {
                    $fn = trim($f);
                    break;
                }
            }
            return ['state' => 'disabled', 'function' => $fn, 'detail' => "loaded, but $fn() is listed in disable_functions"];
        }
        $win = PHP_OS_FAMILY === 'Windows';
        $dir = (string)ini_get('extension_dir');
        $file = $win ? "php_$ext.dll" : "$ext.so";
        $path = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $file;
        $exists = $dir !== '' && @is_file($path);
        $enabledIn = self::iniEnables($ext);
        if ($enabledIn !== null) {
            $detail = "\"extension=$ext\" is enabled in $enabledIn, but PHP could not load it. ";
            if (!$exists) {
                $detail .= "$file was not found in extension_dir ($dir)"
                    . (preg_match('#^([a-zA-Z]:[\\\\/]|/)#', $dir) ? '.' : ' — extension_dir is a relative path; set it to the full path (e.g. C:\\PHP\\ext).');
            } elseif ($win) {
                $phpDir = dirname(rtrim($dir, '/\\'));
                $dlls = array_map('basename', glob($phpDir . '/*.dll') ?: []);
                $dlls = array_values(array_filter($dlls, static fn($d) => !preg_match('/^php\d*(ts)?\.dll$|^php_/i', $d)));
                $detail .= "On Windows this usually means a DLL that $file depends on cannot be found by Apache. "
                    . 'The helper DLLs in ' . $phpDir . ($dlls ? ' (' . implode(', ', array_slice($dlls, 0, 8)) . (count($dlls) > 8 ? ', …' : '') . ')' : '')
                    . " must be loadable: add $phpDir to the system PATH and restart Windows, or load them in httpd.conf with LoadFile. "
                    . 'The Apache error log shows "PHP Startup: Unable to load dynamic library" with the exact file.';
            } else {
                $detail .= 'The Apache/PHP error log shows "PHP Startup: Unable to load dynamic library" with the reason (often a missing system library or a build for another PHP version).';
            }
            return ['state' => 'load-failed', 'detail' => $detail];
        }
        if ($exists) {
            return ['state' => 'not-enabled', 'detail' => "$file exists in $dir but no php.ini enables it: add \"extension=$ext\" to " . (php_ini_loaded_file() ?: 'php.ini') . ' and restart the web server.'];
        }
        return ['state' => 'not-installed', 'detail' => $win
            ? "$file is not in extension_dir ($dir)."
            : "Install it, e.g. \"apt install php-$ext\" (Debian/Ubuntu) or \"dnf install php-$ext\", then restart the web server."];
    }

    /** The php.ini file that enables an extension (uncommented "extension=…" line), or null. */
    private static function iniEnables(string $ext): ?string
    {
        $files = [];
        if (function_exists('php_ini_loaded_file') && ($f = php_ini_loaded_file())) {
            $files[] = $f;
        }
        if (function_exists('php_ini_scanned_files') && ($scanned = php_ini_scanned_files())) {
            foreach (explode(',', $scanned) as $f) {
                $files[] = trim($f);
            }
        }
        $re = '/^\s*extension\s*=\s*["\']?(?:[^"\'\s;]*[\/\\\\])?(?:php_)?' . preg_quote($ext, '/') . '(?:\.dll|\.so)?["\']?\s*(?:;.*)?$/mi';
        foreach ($files as $f) {
            $txt = @file_get_contents($f);
            if ($txt !== false && preg_match($re, $txt)) {
                return $f;
            }
        }
        return null;
    }

    public static function disabledFunction(string $fn): string
    {
        return I18n::t('net2ftp requires the PHP function "{name}" but it is disabled on this server (disable_functions in php.ini). Please contact the administrator.', ['name' => $fn]);
    }

    public static function fn(string $name): bool
    {
        return function_exists($name); // PHP 8 removes functions listed in disable_functions
    }

    /**
     * @return array{fatal:string[], protocols:array<string,?string>, features:array<string,?string>,
     *               notices:string[], warnings:string[], checks:array<int,array{group:string,name:string,status:string,detail:string}>}
     */
    public static function report(bool $checkDatabase = true): array
    {
        if (self::$report !== null && (!$checkDatabase || isset(self::$report['dbChecked']))) {
            return self::$report;
        }
        $fatal = $warnings = $notices = $checks = $hints = [];
        $add = static function (string $group, string $name, string $status, string $detail = '') use (&$checks): void {
            $checks[] = ['group' => $group, 'name' => $name, 'status' => $status, 'detail' => $detail];
        };

        // ---------------------------------------------------------- PHP core
        $add('PHP', 'PHP version', 'ok', PHP_VERSION . ' (' . PHP_SAPI . ')');

        if (!self::fn('session_start')) {
            $fatal[] = self::missing('session');
            $add('PHP', 'session', 'error', 'required');
        } else {
            $add('PHP', 'session', 'ok');
        }
        if (!self::fn('filter_var')) {
            $fatal[] = self::missing('filter');
            $add('PHP', 'filter', 'error', 'required');
        } else {
            $add('PHP', 'filter', 'ok');
        }
        if (self::fn('sodium_crypto_secretbox')) {
            $add('PHP', 'sodium', 'ok', 'encrypts credentials in the session');
        } elseif (self::fn('openssl_encrypt') && in_array('aes-256-gcm', openssl_get_cipher_methods(), true)) {
            $add('PHP', 'sodium', 'warn', 'missing — using OpenSSL AES-256-GCM instead');
        } else {
            // Be precise: "not loaded" and "loaded but its functions are disabled" need different fixes.
            if (extension_loaded('sodium')) {
                $why = 'the PHP extension "sodium" is loaded but its functions are disabled (disable_functions in php.ini)';
                $msg = 'net2ftp requires the PHP extension "sodium" (or "openssl") to protect passwords, but "sodium" is loaded with its functions disabled (disable_functions in php.ini). Please contact the administrator.';
            } elseif (extension_loaded('openssl')) {
                $why = 'the PHP extension "sodium" is not loaded and "openssl" cannot be used'
                    . (function_exists('openssl_encrypt') ? ' (no AES-256-GCM support)' : ' (openssl_encrypt is disabled)');
                $msg = 'net2ftp requires the PHP extension "sodium" (or "openssl") to protect passwords, but "sodium" is not loaded and "openssl" cannot be used. Please contact the administrator.';
            } else {
                $why = 'neither the PHP extension "sodium" nor "openssl" is loaded';
                $msg = 'net2ftp requires the PHP extension "sodium" (or "openssl") to protect passwords, but neither is loaded. Please contact the administrator.';
            }
            $fatal[] = I18n::t($msg);
            if (!extension_loaded('sodium')) {
                $hints[] = 'sodium: ' . self::extensionHint('sodium');
            }
            $add('PHP', 'sodium / openssl', 'error', $why . ($hints ? ' — ' . $hints[0] : ''));
        }
        if (!extension_loaded('mbstring')) {
            $warnings[] = 'PHP extension "mbstring" is missing — a slower built-in fallback is used.';
            $add('PHP', 'mbstring', 'warn', 'missing — built-in fallback used');
        } else {
            $add('PHP', 'mbstring', 'ok');
        }
        if (!extension_loaded('fileinfo')) {
            $add('PHP', 'fileinfo', 'warn', 'missing — MIME types guessed from file extensions');
        } else {
            $add('PHP', 'fileinfo', 'ok');
        }
        foreach (['set_time_limit' => 'long zip/copy/search jobs may be stopped by max_execution_time',
                  'ini_set' => 'PHP settings cannot be adjusted at runtime',
                  'dns_get_record' => 'server names are resolved with gethostbyname()',
                  'tempnam' => 'a built-in temp-file routine is used'] as $f => $impact) {
            if (!self::fn($f)) {
                $warnings[] = "PHP function $f() is disabled — $impact.";
                $add('PHP', "$f()", 'warn', "disabled — $impact");
            }
        }

        // ---------------------------------------------------------- folders
        $tmp = App::tmpDir();
        if (!@is_dir($tmp) || !@is_writable($tmp)) {
            $fatal[] = I18n::t('net2ftp requires the folder "{path}" to be writable by the web server, but it is not. Please contact the administrator.', ['path' => self::rel($tmp)]);
            $add('Folders', self::rel($tmp), 'error', 'not writable by the web server user');
        } else {
            $add('Folders', self::rel($tmp), 'ok', 'writable');
        }
        if ((string)App::cfg('secret_key', '') === '') {
            $keyFile = N2F_ROOT . '/storage/secret.key';
            if (!@is_file($keyFile) && !@is_writable(N2F_ROOT . '/storage')) {
                $fatal[] = I18n::t('net2ftp requires the folder "storage" to be writable (or secret_key to be set in config.php), but it is not. Please contact the administrator.');
                $add('Folders', 'storage', 'error', 'not writable and no secret_key configured');
            } else {
                $add('Folders', 'storage/secret.key', 'ok', @is_file($keyFile) ? 'present' : 'will be created');
            }
        } else {
            $add('Folders', 'secret_key', 'ok', 'set in config.php');
        }
        if (self::fn('session_save_path') && strtolower((string)ini_get('session.save_handler')) === 'files') {
            $sp = (string)session_save_path();
            $sp = $sp === '' ? sys_get_temp_dir() : preg_replace('/^.*;/', '', $sp);
            if ($sp !== '' && (!@is_dir($sp) || !@is_writable($sp))) {
                $fatal[] = I18n::t('net2ftp requires a writable PHP session folder (session.save_path = {path}), but it is not writable. Please contact the administrator.', ['path' => $sp]);
                $basedir = (string)ini_get('open_basedir');
                $add('Folders', "session.save_path ($sp)", 'error', $basedir !== ''
                    ? "not writable, or outside open_basedir ($basedir): add the folder to open_basedir or set session.save_path inside it"
                    : 'not writable');
            } else {
                $add('Folders', 'session.save_path', 'ok', $sp);
            }
        }
        if (!is_file(N2F_ROOT . '/config.php') && !getenv('N2F_CONFIG')) {
            $warnings[] = 'config.php not found — running with the defaults from config.sample.php.';
            $add('Folders', 'config.php', 'warn', 'missing — using config.sample.php defaults');
        }

        // ---------------------------------------------------------- protocols
        $enabled = (array)App::cfg('protocols', ['ftp', 'sftp', 's3']);
        $protocols = [];
        if (in_array('ftp', $enabled, true)) {
            if (!self::fn('ftp_connect')) {
                $protocols['ftp'] = self::missing('ftp');
                $add('FTP', 'ftp', 'error', 'FTP is unavailable — ' . self::diagnoseExtension('ftp')['detail']);
            } else {
                $protocols['ftp'] = null;
                $add('FTP', 'ftp', 'ok');
            }
            $ftpsOk = self::fn('ftp_ssl_connect');
            $add('FTP', 'FTPS (ftp_ssl_connect)', $ftpsOk ? 'ok' : 'warn', $ftpsOk ? '' : 'FTP over TLS unavailable');
        }
        if (in_array('sftp', $enabled, true)) {
            if (!is_file(N2F_ROOT . '/lib/phpseclib/Net/SFTP.php')) {
                $protocols['sftp'] = I18n::t('net2ftp requires the bundled library "phpseclib" (folder lib/phpseclib) but it is missing. Please contact the administrator.');
                $add('SFTP / SSH', 'lib/phpseclib', 'error', 'files missing — re-upload the lib/ folder');
            } elseif (!self::fn('fsockopen')) {
                $protocols['sftp'] = self::disabledFunction('fsockopen');
                $add('SFTP / SSH', 'fsockopen()', 'error', 'disabled — SFTP/SSH is unavailable');
            } else {
                $protocols['sftp'] = null;
                $add('SFTP / SSH', 'phpseclib', 'ok', 'bundled');
                if (!extension_loaded('openssl') && !extension_loaded('sodium')) {
                    $warnings[] = 'Neither "openssl" nor "sodium" is installed — SFTP uses slow pure-PHP encryption.';
                    $add('SFTP / SSH', 'openssl', 'warn', 'missing — pure-PHP encryption (slow)');
                }
                if (!extension_loaded('gmp') && !extension_loaded('bcmath')) {
                    $add('SFTP / SSH', 'gmp / bcmath', 'warn', 'missing — slower SSH key exchange');
                }
            }
        }
        if (in_array('s3', $enabled, true)) {
            if (!self::fn('curl_init') || !self::fn('curl_exec')) {
                $protocols['s3'] = self::missing('curl');
                $add('Amazon S3', 'curl', 'error', 'Amazon S3 is unavailable — ' . self::diagnoseExtension('curl')['detail']);
            } elseif (!self::fn('simplexml_load_string')) {
                $protocols['s3'] = self::missing('simplexml');
                $add('Amazon S3', 'simplexml', 'error', 'Amazon S3 is unavailable');
            } else {
                $protocols['s3'] = null;
                $add('Amazon S3', 'curl + simplexml', 'ok');
            }
        }
        if ($protocols && !in_array(null, $protocols, true)) {
            // no protocol at all can be used
            $fatal[] = I18n::t('net2ftp cannot connect to any server:') . ' ' . implode(' ', array_unique(array_values($protocols)));
        }

        // ---------------------------------------------------------- features
        $features = [];
        if (array_key_exists('ftp', $protocols)) {
            $features['ftps'] = self::fn('ftp_ssl_connect') ? null
                : I18n::t('FTP over TLS is not available: net2ftp requires PHP\'s FTP extension built with OpenSSL support, but it is not. Please contact the administrator.');
        }
        // zip downloads are written by net2ftp itself (ZipStream): no extension needed; zlib only compresses them
        $features['zip'] = null;
        $add('Features', 'zip (download as zip)', 'ok', function_exists('deflate_init') ? 'streamed, compressed with zlib' : 'streamed, stored without compression (no zlib)');
        $features['exec'] = App::cfg('ssh_exec_enabled', true) ? null : I18n::t('The SSH terminal is disabled by the administrator.');
        // extract on the server: zip needs ZipArchive, tar needs Phar (+ zlib / bz2 for .tar.gz / .tar.bz2)
        $features['extract'] = class_exists('ZipArchive') || class_exists('PharData') ? null : self::missing('zip');
        $add('Features', 'extract archives', $features['extract'] ? 'warn' : 'ok', implode(', ', array_filter([
            class_exists('ZipArchive') ? 'zip' : 'no zip (' . self::diagnoseExtension('zip')['state'] . ')',
            class_exists('PharData') ? 'tar' : 'no tar (phar ' . self::diagnoseExtension('phar')['state'] . ')',
            function_exists('gzopen') ? 'tar.gz' : 'no tar.gz (zlib missing)',
            function_exists('bzopen') ? 'tar.bz2' : 'no tar.bz2 (bz2 missing)',
        ])));
        $reqDir = SiteRequests::dir();
        $reqOk = (is_dir($reqDir) || @mkdir($reqDir, 0700, true)) && is_writable($reqDir);
        $add('Features', 'abuse / GDPR forms', $reqOk ? 'ok' : 'warn', $reqOk ? $reqDir
            : "$reqDir is not writable: the forms on page.php can't save requests (people are told to write by e-mail)");
        if ($checkDatabase) {
            $hk = Housekeeping::status();
            $mode = (string)(((array)App::cfg('housekeeping', []))['mode'] ?? 'auto');
            $age = isset($hk['started']) ? time() - (int)$hk['started'] : null;
            $add('Maintenance', 'cleanup job (' . $mode . ')', $age === null || $age > 2 * 86400 || !empty($hk['errors']) ? 'warn' : 'ok',
                $age === null ? ($mode === 'cron' ? 'never ran: is the cron job for bin/cleanup.php set up?' : 'has not run yet (runs after the first request each hour)')
                : 'last run ' . date('Y-m-d H:i', (int)$hk['started']) . ' (' . $hk['seconds'] . ' s): '
                  . ($hk['tmp']['deleted'] ?? 0) . ' temp files (' . round(($hk['tmp']['bytes'] ?? 0) / 1048576, 1) . ' MB), '
                  . ($hk['shares']['deleted'] ?? 0) . ' expired shares, ' . ($hk['log']['deleted'] ?? 0) . ' log rows deleted'
                  . (!empty($hk['tmp']['lowDisk']) ? '; LOW DISK SPACE (' . $hk['tmp']['freeMb'] . ' MB free)' : '')
                  . ($hk['errors'] ? '; errors: ' . implode('; ', $hk['errors']) : ''));
        }
        $features['shares'] = Shares::problem();
        $add('Features', 'share links', $features['shares'] === null ? 'ok' : (Shares::cfg('enabled', true) ? 'warn' : 'ok'),
            $features['shares'] === null ? Shares::dir() : (Shares::cfg('enabled', true) ? $features['shares'] . ' (' . Shares::dir() . ')' : 'disabled in config.php'));

        // ---------------------------------------------------------- database (action log)
        $features['log'] = null;
        if (App::cfg('log_enabled', true)) {
            // when logging is mandatory, every request verifies the database
            $dbProblem = self::databaseProblem($checkDatabase || (bool)App::cfg('log_required', false));
            if ($dbProblem !== null) {
                $features['log'] = $dbProblem;
                $add('MySQL', 'action log', App::cfg('log_required', false) ? 'error' : 'warn', $dbProblem);
                if (App::cfg('log_required', false)) {
                    $fatal[] = $dbProblem;
                } else {
                    $notices[] = I18n::t('Actions are currently not being logged.') . ' ' . $dbProblem;
                }
            } elseif ($checkDatabase) {
                $add('MySQL', 'action log', 'ok', 'connected, tables present');
            }
        } else {
            $add('MySQL', 'action log', 'warn', 'disabled in config.php (log_enabled = false)');
        }

        if (($mm = Maintenance::message()) !== null) {
            $notices[] = $mm !== '' ? $mm : I18n::t('net2ftp is being maintained. Please try again in a few minutes.');
        }
        self::$report = compact('fatal', 'protocols', 'features', 'notices', 'warnings', 'checks', 'hints');
        if ($checkDatabase) {
            self::$report['dbChecked'] = true;
        }
        return self::$report;
    }

    /** End-user message describing why the database cannot be used, or null when it is fine. */
    public static function databaseProblem(bool $connect = true): ?string
    {
        $dsn = (string)(App::cfg('db', [])['dsn'] ?? '');
        if ($dsn === '') {
            return I18n::t('net2ftp requires a MySQL database for its action log, but none is configured. Please contact the administrator.');
        }
        if (!class_exists('PDO')) {
            return self::missing('pdo');
        }
        $driver = strtolower(strstr($dsn, ':', true) ?: '');
        if (!in_array($driver, \PDO::getAvailableDrivers(), true)) {
            return self::missing($driver === 'mysql' ? 'pdo_mysql' : 'pdo_' . $driver);
        }
        if (!$connect) {
            return null;
        }
        $pdo = Db::get();
        if (!$pdo) {
            return self::describeDbError(Db::lastError());
        }
        try {
            $pdo->query('SELECT 1 FROM n2f_action_log LIMIT 1');
        } catch (\Throwable $e) {
            return self::describeDbError($e->getMessage());
        }
        return null;
    }

    public static function describeDbError(string $raw): string
    {
        $msg = match (true) {
            str_contains($raw, 'could not find driver') => null,
            (bool)preg_match('/\[(2002|2003|2006)\]|Connection refused|No such file|timed out|getaddrinfo/i', $raw)
                => 'net2ftp requires MySQL for its action log, but the MySQL server is not running or cannot be reached. Please contact the administrator.',
            str_contains($raw, '[1045]') => 'net2ftp requires MySQL for its action log, but it cannot log in to MySQL (wrong database user or password in config.php). Please contact the administrator.',
            str_contains($raw, '[1049]') => 'net2ftp requires MySQL for its action log, but the database does not exist (create it and import sql/schema.sql). Please contact the administrator.',
            str_contains($raw, '[1044]') || str_contains($raw, '[1142]') => 'net2ftp requires MySQL for its action log, but the database user is missing privileges. Please contact the administrator.',
            (bool)preg_match('/42S02|\[1146\]|no such table/i', $raw) => 'net2ftp requires MySQL for its action log, but the database tables are missing (import sql/schema.sql). Please contact the administrator.',
            default => 'net2ftp requires MySQL for its action log, but the database is not usable. Please contact the administrator.',
        };
        if ($msg === null) {
            return self::missing('pdo_mysql');
        }
        return I18n::t($msg);
    }

    /** Throw a user-facing error if a protocol cannot be used. */
    public static function requireProtocol(string $protocol): void
    {
        $r = self::report(false);
        if (!array_key_exists($protocol, $r['protocols'])) {
            throw new UserError('This protocol is not enabled.', 403);
        }
        if ($r['protocols'][$protocol] !== null) {
            throw new UserError($r['protocols'][$protocol], 503);
        }
    }

    public static function requireFeature(string $feature): void
    {
        $msg = self::report(false)['features'][$feature] ?? null;
        if ($msg !== null) {
            throw new UserError($msg, 503);
        }
    }

    /** What the browser needs to know (no internal details). */
    public static function forClient(): array
    {
        $r = self::report(true);
        return [
            'fatal'     => $r['fatal'],
            // When net2ftp cannot start, say which PHP did the check: servers often run several PHP
            // versions/pools (cPanel MultiPHP, Plesk, php8.x-fpm), and phpinfo() may come from another one.
            'env'       => $r['fatal'] ? self::environment() . ($r['hints'] ? "\nHint — " . implode("\nHint — ", $r['hints']) : '') : null,
            'protocols' => $r['protocols'],
            'features'  => array_intersect_key($r['features'], array_flip(['ftps', 'zip', 'exec', 'extract', 'shares'])),
            'notices'   => $r['notices'],
        ];
    }

    /**
     * Why an extension is not loaded, from what can be seen on disk — the most common causes are a
     * wrong extension_dir, a commented-out "extension=" line, or (on Windows) a DLL the extension
     * depends on that Apache cannot find.
     */
    public static function extensionHint(string $ext): string
    {
        $win = PHP_OS_FAMILY === 'Windows';
        $dir = (string)ini_get('extension_dir');
        $file = $win ? "php_$ext.dll" : "$ext.so";
        $relative = $dir === '' || !($win ? preg_match('#^([a-zA-Z]:[\\\\/]|\\\\\\\\)#', $dir) : str_starts_with($dir, '/'));
        if ($relative) {
            return "extension_dir is \"$dir\", a relative path: set it to the full path"
                . ($win ? ' (e.g. extension_dir = "C:\\PHP\\ext")' : '') . ' in php.ini.';
        }
        $path = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $file;
        if (!@is_file($path)) {
            return "$file was not found in extension_dir ($dir).";
        }
        $deps = ['sodium' => 'libsodium.dll', 'openssl' => 'libssl-*.dll and libcrypto-*.dll', 'curl' => 'libssh2.dll, libssl-*.dll and libcrypto-*.dll'];
        $hint = "$file exists in $dir but is not loaded: check that php.ini contains \"extension=$ext\" without a leading \";\"";
        if ($win && isset($deps[$ext])) {
            $phpDir = dirname($dir);
            $hint .= ". On Windows it also needs $deps[$ext] from $phpDir, which Apache cannot find unless $phpDir is in the system PATH"
                . " (then restart Windows) or loaded in httpd.conf with LoadFile";
        }
        return $hint . '. The Apache error log shows "PHP Startup: Unable to load dynamic library" with the exact reason.';
    }

    /** Identifies the PHP that runs net2ftp (version, SAPI, php.ini actually loaded). */
    public static function environment(): string
    {
        $ini = function_exists('php_ini_loaded_file') ? (php_ini_loaded_file() ?: 'none') : 'unknown';
        $scanned = function_exists('php_ini_scanned_files') ? (string)php_ini_scanned_files() : '';
        $dir = $scanned !== '' ? dirname(trim(explode(',', $scanned)[0])) : '';
        return 'Checked by PHP ' . PHP_VERSION . ' (' . PHP_SAPI . '), php.ini: ' . $ini
            . ($dir !== '' && $dir !== '.' ? ', extra .ini files: ' . $dir : '');
    }

    private static function rel(string $path): string
    {
        return str_starts_with($path, N2F_ROOT . '/') ? substr($path, strlen(N2F_ROOT) + 1) : $path;
    }
}
