<?php

namespace App\Mappers\CmsMapper;

use App\Models\Artist;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsUploadedFile;
use App\Exceptions\CmsArtistException;

final class CmsArtistUploadMapper
{
    /** @var array<string, string> */
    private const IMAGE_MIME_TO_EXTENSION = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
    ];

    // Validates one uploaded artist image selection against the shared CMS rules.
    public function validateImageUpload(CmsUploadedFile $file, string $label): string
    {
        if (!$file->hasUpload()) {
            return '';
        }

        if ($file->errorCode !== UPLOAD_ERR_OK) {
            return 'The ' . $label . ' upload failed. Please try again.';
        }

        if ($file->size <= 0 || $file->size > 20 * 1024 * 1024) {
            return 'The ' . $label . ' must be smaller than ' . $this->formatMegabytes(20 * 1024 * 1024) . ' MB.';
        }

        if ($file->temporaryPath === '' || !is_uploaded_file($file->temporaryPath)) {
            return 'The ' . $label . ' upload is not valid.';
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);

        return isset(self::IMAGE_MIME_TO_EXTENSION[$mimeType]) ? '' : 'The selected ' . $label . ' type is not supported.';
    }

    // Resolves the stored image path after applying any uploaded artist image.
    public function resolveImagePath(CmsArtistFormInput $input, ?Artist $existingArtist): string
    {
        $imagePath = $existingArtist?->imageUrl ?? $input->imageUrl;

        if ($input->imageUpload->hasUpload()) {
            $imagePath = $this->storeUploadedImage($input->imageUpload, 'artist-image');
        }

        return trim((string) $imagePath);
    }

    // Stores one uploaded artist image and returns the public path used by the frontend.
    public function storeUploadedImage(CmsUploadedFile $file, string $prefix): string
    {
        $validationMessage = $this->validateImageUpload($file, 'artist image');

        if ($validationMessage !== '') {
            throw new CmsArtistException($validationMessage);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);
        $extension = self::IMAGE_MIME_TO_EXTENSION[$mimeType] ?? null;

        if ($extension === null) {
            throw new CmsArtistException('The uploaded file type is not supported.');
        }

        $uploadDirectory = dirname(__DIR__, 3) . '/public/uploads';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
            throw new CmsArtistException('Unable to create the upload directory.');
        }

        $fileName = $prefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        $targetPath = $uploadDirectory . '/' . $fileName;

        if (!move_uploaded_file($file->temporaryPath, $targetPath)) {
            throw new CmsArtistException('The uploaded file could not be saved.');
        }

        return '/uploads/' . $fileName;
    }

    // Formats a byte limit into the MB label shown in the upload validation error.
    private function formatMegabytes(int $bytes): string
    {
        return number_format($bytes / (1024 * 1024), 0);
    }
}
