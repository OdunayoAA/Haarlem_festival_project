<?php

namespace App\Services;

final class ImageUploadService
{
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

        $size = (int)($upload['size'] ?? 0);
        if ($size > 3_000_000) {
            throw new \Exception('Image too large (max 3MB)');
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
}
