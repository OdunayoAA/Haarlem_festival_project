<?php

namespace App\Services\Admin\Support;

use App\Exceptions\ValidationException;
use App\Models\Admin\Content\AdminUploadedFile;

final class AdminUploadStorage
{
    // Loads one uploaded file from a normal form field. //
    public function mapUpload(array $files, string $field): AdminUploadedFile
    {
        return new AdminUploadedFile((string) ($files[$field]['name'] ?? ''), (string) ($files[$field]['type'] ?? ''), (string) ($files[$field]['tmp_name'] ?? ''), (int) ($files[$field]['error'] ?? UPLOAD_ERR_NO_FILE), (int) ($files[$field]['size'] ?? 0));
    }

    // Loads one nested uploaded file from the fixed-page form. //
    public function mapNestedUpload(mixed $uploads, string $index): AdminUploadedFile
    {
        if (!is_array($uploads)) {
            return new AdminUploadedFile();
        }
        return new AdminUploadedFile((string) ($uploads['name'][$index]['image_file'] ?? ''), (string) ($uploads['type'][$index]['image_file'] ?? ''), (string) ($uploads['tmp_name'][$index]['image_file'] ?? ''), (int) ($uploads['error'][$index]['image_file'] ?? UPLOAD_ERR_NO_FILE), (int) ($uploads['size'][$index]['image_file'] ?? 0));
    }

    // Stores one uploaded fixed-page image. //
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

    // Loads the uploaded file extension. //
    private function extractExtension(AdminUploadedFile $file): string
    {
        return strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
    }

    // Guards the allowed uploaded image extensions. //
    private function guardAllowedExtension(string $extension): void
    {
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            return;
        }
        throw new ValidationException('Only JPG, PNG, GIF, WEBP, and SVG uploads are allowed.');
    }

    // Loads the fixed-page upload directory path. //
    private function uploadDirectory(): string
    {
        return dirname(__DIR__, 4) . '/public/uploads';
    }

    // Builds one unique fixed-page upload filename. //
    private function buildTargetFileName(string $extension): string
    {
        return 'cms-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
    }

    // Creates the upload directory when it does not exist. //
    private function ensureDirectory(string $directory): void
    {
        if (is_dir($directory) || mkdir($directory, 0777, true) || is_dir($directory)) {
            return;
        }
        throw new ValidationException('The uploads folder could not be created.');
    }

    // Moves one uploaded file into the public uploads folder. //
    private function moveUploadedFile(AdminUploadedFile $file, string $path): void
    {
        if (move_uploaded_file($file->temporaryPath, $path)) {
            return;
        }
        throw new ValidationException('The uploaded image could not be saved.');
    }
}
