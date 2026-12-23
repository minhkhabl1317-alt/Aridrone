<?php

declare(strict_types=1);

namespace App\Core;

final class Asset
{
    public static function url(?string $path): string
    {
        $path = trim((string) $path);
        if ($path === '' || preg_match('#^(?:https?:)?//#i', $path) === 1 || str_starts_with($path, 'data:')) {
            return $path;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');
        $path = preg_replace('#^public/#', '', $path) ?? $path;
        $scriptDirectory = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
        $publicBase = str_ends_with($scriptDirectory, '/public') ? $scriptDirectory : $scriptDirectory . '/public';

        return $publicBase . '/' . $path;
    }
}
