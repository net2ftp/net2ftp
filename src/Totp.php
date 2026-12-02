<?php
declare(strict_types=1);

namespace Net2ftp;

/** Time-based one-time passwords (RFC 6238, as used by Google/Microsoft Authenticator): 6 digits, 30 s. */
final class Totp
{
    private const B32 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public static function newSecret(): string
    {
        $raw = random_bytes(20);
        $bits = '';
        foreach (str_split($raw) as $c) {
            $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
        }
        $out = '';
        foreach (str_split($bits, 5) as $chunk) {
            $out .= self::B32[bindec(str_pad($chunk, 5, '0'))];
        }
        return $out;
    }

    public static function uri(string $secret, string $account, string $issuer = 'net2ftp'): string
    {
        return 'otpauth://totp/' . rawurlencode($issuer . ':' . $account) . '?secret=' . $secret
            . '&issuer=' . rawurlencode($issuer) . '&algorithm=SHA1&digits=6&period=30';
    }

    public static function code(string $secret, int $step): string
    {
        $key = self::decode($secret);
        $h = hash_hmac('sha1', pack('N2', 0, $step), $key, true);
        $o = ord($h[19]) & 0x0F;
        $n = ((ord($h[$o]) & 0x7F) << 24 | ord($h[$o + 1]) << 16 | ord($h[$o + 2]) << 8 | ord($h[$o + 3])) % 1000000;
        return str_pad((string)$n, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Check a code, allowing one step of clock difference. A code can be used only once
     * (the last accepted step is stored), so an observed code can't be replayed.
     */
    public static function verify(string $secret, string $code): bool
    {
        $code = preg_replace('/\D/', '', $code) ?? '';
        if (strlen($code) !== 6 || $secret === '') {
            return false;
        }
        $now = intdiv(time(), 30);
        $lastFile = App::tmpDir() . '/admin-totp-last';
        $last = (int)@file_get_contents($lastFile);
        foreach ([$now - 1, $now, $now + 1] as $step) {
            if ($step > $last && hash_equals(self::code($secret, $step), $code)) {
                @file_put_contents($lastFile, (string)$step, LOCK_EX);
                return true;
            }
        }
        return false;
    }

    private static function decode(string $b32): string
    {
        $b32 = strtoupper(preg_replace('/[\s=-]/', '', $b32) ?? '');
        $bits = '';
        foreach (str_split($b32) as $c) {
            $p = strpos(self::B32, $c);
            if ($p !== false) {
                $bits .= str_pad(decbin($p), 5, '0', STR_PAD_LEFT);
            }
        }
        $out = '';
        foreach (str_split($bits, 8) as $byte) {
            if (strlen($byte) === 8) {
                $out .= chr(bindec($byte));
            }
        }
        return $out;
    }
}
