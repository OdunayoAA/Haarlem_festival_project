<?php

namespace App\Services\Admin\Support;

use App\Exceptions\ValidationException;
use App\Models\Admin\Content\AdminUploadedFile;

final class AdminUploadStorage
{
    // Read $_FILES field values, build AdminUploadedFile object. //
    public function mapUpload(array $files, string $field): AdminUploadedFile
    {
        return new AdminUploadedFile((string) ($files[$field]['name'] ?? ''), (string) ($files[$field]['type'] ?? ''), (string) ($files[$field]['tmp_name'] ?? ''), (int) ($files[$field]['error'] ?? UPLOAD_ERR_NO_FILE), (int) ($files[$field]['size'] ?? 0));
    }

    // Extract extension, validate type, resolve path/name, ensure folder, move file, return public URL. //
    public function storeUploadedFile(AdminUploadedFile $file): string
    {
        $extension = $this->extractExtension($file);
        $this->guardAllowedExtension($extension);
        $directory = $this->uploadDirectory();
        $target = $this->buildTargetFileName($extension);
        $this->ensureDirectory($directory);
        $this->moveUploadedFile($file, $directory . '/' . $target);
        return '/uploads/' . $target;
    }

    // Read filename extension and normalize to lowercase. //
    private function extractExtension(AdminUploadedFile $file): string
    {
        return strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
    }

    // Check extension whitelist, allow and return, otherwise throw validation error. //
    private function guardAllowedExtension(string $extension): void
    {
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            return;
        }
        throw new ValidationException('Only JPG, PNG, GIF, WEBP, and SVG uploads are allowed.');
    }

    // Resolve absolute directory path for public uploads. //
    private function uploadDirectory(): string
    {
        return dirname(__DIR__, 4) . '/public/uploads';
    }

    // Build unique filename using timestamp + random bytes + extension. //
    private function buildTargetFileName(string $extension): string
    {
        return 'cms-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
    }

    // Check folder exists, try create if missing, throw if still unavailable. //
    private function ensureDirectory(string $directory): void
    {
        if (is_dir($directory) || mkdir($directory, 0777, true) || is_dir($directory)) {
            return;
        }
        throw new ValidationException('The uploads folder could not be created.');
    }

    // Move temporary upload to target path, return on success, throw on failure. //
    private function moveUploadedFile(AdminUploadedFile $file, string $path): void
    {
        if (move_uploaded_file($file->temporaryPath, $path)) {
            return;
        }
        throw new ValidationException('The uploaded image could not be saved.');
    }
}
