<?php

namespace App\Mappers\Page;

final class PageAssetPathMapper
{
    // This normalizes one stored public media value into the single shared upload path format. //
    public function normalizeStoredImagePath(?string $path): string
    {
        $value = trim((string) $path);

        if ($value === '') {
            return '';
        }

        return $this->isRenderablePath($value) ? $value : '/uploads/' . ltrim($value, '/');
    }

    // This finds the first image object in one list that matches the requested image type. //
    public function firstImageOfType(array $images, string $type): ?object
    {
        foreach ($images as $image) {
            if (($image->imageType ?? null) === $type) {
                return $image;
            }
        }

        return null;
    }

    // This tells the page mappers whether one stored media path can already be rendered as-is. //
    public function isRenderablePath(string $path): bool
    {
        return str_starts_with($path, '/')
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, '//')
            || str_starts_with($path, 'data:');
    }
}
