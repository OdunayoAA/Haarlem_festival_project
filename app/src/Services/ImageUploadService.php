<?php

namespace App\Services;

final class ImageUploadService
{
    // Default app-level image upload cap in megabytes.
    private const DEFAULT_MAX_UPLOAD_MB = 10;

    // Store uploaded image and return public file path.
    public function store(mixed $upload): ?string
    {
        if (!is_array($upload)) {
            return null;
        }

        $error = (int)($upload['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($error !== UPLOAD_ERR_OK) {
            throw new \Exception('Image upload failed');
        }

        $maxBytes = $this->resolveMaxUploadBytes();
        $size = (int)($upload['size'] ?? 0);
        if ($size > $maxBytes) {
            $maxMb = (int)round($maxBytes / 1024 / 1024);
            throw new \Exception('Image too large (max ' . $maxMb . 'MB)');
        }

        $tmpName = (string)($upload['tmp_name'] ?? '');
        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            throw new \Exception('Invalid image upload');
        }

        $mimeType = mime_content_type($tmpName) ?: '';
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $extension = $extensions[$mimeType] ?? null;
        if ($extension === null) {
            throw new \Exception('Only JPG/PNG/WEBP allowed');
        }

        $uploadDirectory = __DIR__ . '/../../public/uploads';
        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0775, true);
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
        $targetPath = $uploadDirectory . '/' . $fileName;
        if (!move_uploaded_file($tmpName, $targetPath)) {
            throw new \Exception('Failed to store image');
        }

        return '/uploads/' . $fileName;
    }

    // Resolve upload cap from env, fallback to DEFAULT_MAX_UPLOAD_MB.
    private function resolveMaxUploadBytes(): int
    {
        $configuredMb = (int)(getenv('IMAGE_UPLOAD_MAX_MB') ?: self::DEFAULT_MAX_UPLOAD_MB);
        $safeMb = $configuredMb > 0 ? $configuredMb : self::DEFAULT_MAX_UPLOAD_MB;
        return $safeMb * 1024 * 1024;
    }
}
