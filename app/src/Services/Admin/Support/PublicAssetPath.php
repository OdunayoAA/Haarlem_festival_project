<?php

namespace App\Services\Admin\Support;

final class PublicAssetPath
{
    public static function resolve(string $value): string
    {
        $path = trim($value);

        if ($path === '') {
            return '';
        }

        if (str_starts_with($path, '/')
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, '//')
            || str_starts_with($path, 'data:')) {
            return $path;
        }

        return '/uploads/' . ltrim($path, '/');
    }
}
