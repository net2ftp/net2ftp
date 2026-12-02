<?php
declare(strict_types=1);

/*
 * Fallbacks for optional PHP extensions, so a missing extension degrades instead of crashing.
 * Only the functions net2ftp itself uses are covered. Each is defined only when missing.
 */

// ---------------------------------------------------------------- mbstring (UTF-8 only)
if (!function_exists('mb_check_encoding')) {
    function mb_check_encoding($value = null, $encoding = null): bool
    {
        return preg_match('//u', (string)$value) === 1;
    }
}
if (!function_exists('mb_internal_encoding')) {
    function mb_internal_encoding($encoding = null)
    {
        return $encoding === null ? 'UTF-8' : true;
    }
}
if (!function_exists('mb_strlen')) {
    function mb_strlen($string, $encoding = null): int
    {
        $string = (string)$string;
        if (function_exists('iconv_strlen')) {
            $n = @iconv_strlen($string, 'UTF-8');
            if ($n !== false) {
                return $n;
            }
        }
        $n = preg_match_all('/./us', $string);
        return $n === false ? strlen($string) : $n;
    }
}
if (!function_exists('mb_substr')) {
    function mb_substr($string, $start, $length = null, $encoding = null): string
    {
        $chars = preg_split('//u', (string)$string, -1, PREG_SPLIT_NO_EMPTY);
        if ($chars === false) {
            return $length === null ? substr((string)$string, (int)$start) : substr((string)$string, (int)$start, (int)$length);
        }
        return implode('', $length === null ? array_slice($chars, (int)$start) : array_slice($chars, (int)$start, (int)$length));
    }
}
if (!function_exists('mb_strimwidth')) {
    function mb_strimwidth($string, $start, $width, $trim_marker = '', $encoding = null): string
    {
        $s = mb_substr((string)$string, (int)$start);
        if (mb_strlen($s) <= $width) {
            return $s;
        }
        return mb_substr($s, 0, max(0, $width - mb_strlen($trim_marker))) . $trim_marker;
    }
}
if (!function_exists('mb_stripos')) {
    function mb_stripos($haystack, $needle, $offset = 0, $encoding = null)
    {
        if (preg_match('/' . preg_quote((string)$needle, '/') . '/iu', (string)$haystack, $m, PREG_OFFSET_CAPTURE, (int)$offset)) {
            return mb_strlen(substr((string)$haystack, 0, $m[0][1]));
        }
        return false;
    }
}
if (!function_exists('mb_convert_encoding')) {
    /** Supports the conversions net2ftp needs: ISO-8859-1 <-> UTF-8. */
    function mb_convert_encoding($string, $to, $from = null)
    {
        $string = (string)$string;
        $to = strtoupper((string)$to);
        $from = strtoupper((string)($from ?? 'UTF-8'));
        if (function_exists('iconv')) {
            $r = @iconv($from, $to . '//TRANSLIT', $string);
            if ($r !== false) {
                return $r;
            }
        }
        if ($to === 'UTF-8' && $from === 'ISO-8859-1') {
            return preg_replace_callback('/[\x80-\xFF]/', static fn($m) => chr(0xC0 | (ord($m[0]) >> 6)) . chr(0x80 | (ord($m[0]) & 0x3F)), $string) ?? $string;
        }
        if ($to === 'ISO-8859-1' && $from === 'UTF-8') {
            return preg_replace_callback('/[\xC0-\xFF][\x80-\xBF]+/', static function ($m) {
                $cp = mb_ord_fallback($m[0]);
                return $cp !== null && $cp < 256 ? chr($cp) : '?';
            }, $string) ?? $string;
        }
        return $string;
    }

    function mb_ord_fallback(string $c): ?int
    {
        $b = array_values(unpack('C*', $c));
        $n = count($b);
        if ($n === 2) {
            return (($b[0] & 0x1F) << 6) | ($b[1] & 0x3F);
        }
        if ($n === 3) {
            return (($b[0] & 0x0F) << 12) | (($b[1] & 0x3F) << 6) | ($b[2] & 0x3F);
        }
        if ($n === 4) {
            return (($b[0] & 0x07) << 18) | (($b[1] & 0x3F) << 12) | (($b[2] & 0x3F) << 6) | ($b[3] & 0x3F);
        }
        return null;
    }
}

// ---------------------------------------------------------------- functions hosts commonly disable
if (!function_exists('fnmatch')) {
    function fnmatch($pattern, $filename, $flags = 0): bool
    {
        $re = '#^' . strtr(preg_quote((string)$pattern, '#'), ['\*' => '.*', '\?' => '.', '\[' => '[', '\]' => ']']) . '$#'
            . (($flags & 16) ? 'i' : '');   // 16 = FNM_CASEFOLD
        return (bool)preg_match($re, (string)$filename);
    }
}
if (!defined('FNM_CASEFOLD')) {
    define('FNM_CASEFOLD', 16);
}
