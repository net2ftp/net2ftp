<?php
declare(strict_types=1);

namespace Net2ftp;

/** Remote path helpers. All remote paths are absolute, '/'-separated, without trailing slash (except root). */
final class Path
{
    public static function normalize(string $path): string
    {
        $path = str_replace(["\\", "\0"], ['/', ''], $path);
        $out = [];
        foreach (explode('/', $path) as $seg) {
            if ($seg === '' || $seg === '.') {
                continue;
            }
            if ($seg === '..') {
                array_pop($out);
                continue;
            }
            $out[] = $seg;
        }
        return '/' . implode('/', $out);
    }

    public static function join(string $dir, string $name): string
    {
        return self::normalize(rtrim($dir, '/') . '/' . $name);
    }

    public static function parent(string $path): string
    {
        $path = self::normalize($path);
        if ($path === '/') {
            return '/';
        }
        $p = substr($path, 0, (int)strrpos($path, '/'));
        return $p === '' ? '/' : $p;
    }

    public static function basename(string $path): string
    {
        $path = self::normalize($path);
        return $path === '/' ? '' : substr($path, (int)strrpos($path, '/') + 1);
    }

    /** Validate a single file/directory name typed by the user. */
    public static function validName(string $name): string
    {
        $name = trim($name);
        if ($name === '' || $name === '.' || $name === '..' || strpbrk($name, "/\\\0") !== false || mb_strlen($name) > 255) {
            throw new UserError('Invalid name: “{name}”. Names cannot be empty or contain / or \\.', 400, ['name' => $name]);
        }
        return $name;
    }

    /** True when $child is $parent itself or inside it. */
    public static function isInside(string $child, string $parent): bool
    {
        $child = self::normalize($child);
        $parent = self::normalize($parent);
        return $child === $parent || ($parent === '/' ? true : str_starts_with($child, $parent . '/'));
    }
}
