<?php
/*
 * net2ftp v2 — preflight check.
 *
 * IMPORTANT: this file must stay parseable by very old PHP versions (5.x / 7.x):
 * no typed properties, no short closures, no match, no named arguments, no "?->".
 * It runs before anything else so that a too-old PHP produces a clear message
 * instead of a parse error.
 */

define('N2F_MIN_PHP', '8.1.0');

/**
 * @param string $mode 'json' (api.php), 'html' (admin.php) or 'cli'
 */
function n2f_preflight($mode)
{
    if (version_compare(PHP_VERSION, N2F_MIN_PHP, '>=')) {
        return;
    }
    $msg = 'net2ftp requires PHP ' . N2F_MIN_PHP . ' or newer but this web server runs PHP ' . PHP_VERSION
        . '. Please contact the administrator.';
    n2f_preflight_fail($mode, $msg);
}

function n2f_preflight_fail($mode, $msg)
{
    if ($mode === 'cli') {
        fwrite(STDERR, $msg . PHP_EOL);
        exit(1);
    }
    if (!headers_sent()) {
        header('Cache-Control: no-store');
        if (function_exists('http_response_code')) {
            http_response_code(503);
        } else {
            header('HTTP/1.1 503 Service Unavailable');
        }
    }
    if ($mode === 'json') {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        // json_encode may itself be unavailable on exotic builds: build the JSON by hand.
        echo '{"ok":false,"status":503,"fatal":true,"error":"' . addcslashes($msg, "\"\\/\n\r\t") . '"}';
    } else {
        if (!headers_sent()) {
            header('Content-Type: text/html; charset=utf-8');
        }
        echo '<!doctype html><meta charset="utf-8"><title>net2ftp</title>'
            . '<div style="font:15px/1.5 system-ui,sans-serif;max-width:640px;margin:15vh auto;padding:24px;border-radius:12px;background:#fdecee;color:#8a1c24">'
            . '<b>net2ftp cannot start</b><br>' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</div>';
    }
    exit;
}
