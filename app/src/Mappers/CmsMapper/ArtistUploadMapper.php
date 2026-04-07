<?php

namespace App\Mappers\CmsMapper;

use App\Exceptions\ConflictException;
use App\Exceptions\ValidationException;
use App\Models\Artist;
use App\Models\Cms\ArtistAlbumFormData;
use App\Models\Cms\ArtistFormData;
use App\Models\Cms\CmsEventMediaSlotInput;
use App\Models\Cms\CmsUploadedFile;

final class ArtistUploadMapper
{
    /** @var array<string, string> */
    private const IMAGE_MIME_TO_EXTENSION = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
    ];

    // Validates one uploaded artist image selection against the CMS rules.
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
    public function resolveImagePath(ArtistFormData $form, ?Artist $existingArtist): string
    {
        return $this->resolveAssetPath(
            currentValue: $existingArtist?->imageUrl ?? $form->imageUrl,
            upload: $form->imageUpload,
            prefix: 'artist-image',
            label: 'artist image',
        );
    }

    // Resolves the stored album cover path after applying any uploaded album image.
    public function resolveAlbumCoverPath(ArtistAlbumFormData $album, int $index): string
    {
        return $this->resolveAssetPath(
            currentValue: $album->coverImage,
            upload: $album->coverImageUpload,
            prefix: 'artist-album-' . $index,
            label: 'album cover',
        );
    }

    /**
     * @param CmsEventMediaSlotInput[] $mediaSlots
     * @return array<string, string>
     */
    // Resolves the stored artist detail media paths after applying any uploaded files.
    public function resolveMediaSlotPaths(array $mediaSlots): array
    {
        $paths = [];

        foreach ($mediaSlots as $slot) {
            $paths[$slot->imageType] = $this->resolveAssetPath(
                currentValue: $slot->currentValue,
                upload: $slot->upload,
                prefix: 'artist-media-' . $slot->imageType,
                label: 'detail media',
            );
        }

        return $paths;
    }

    // Resolves one stored public path by reusing the current value unless a new upload is present.
    private function resolveAssetPath(string $currentValue, CmsUploadedFile $upload, string $prefix, string $label): string
    {
        $assetPath = trim($currentValue);

        if ($upload->hasUpload()) {
            $assetPath = $this->storeUploadedImage($upload, $prefix, $label);
        }

        return $assetPath;
    }

    // Stores one uploaded image and returns the public path used by the frontend.
    public function storeUploadedImage(CmsUploadedFile $file, string $prefix, string $label = 'artist image'): string
    {
        $validationMessage = $this->validateImageUpload($file, $label);

        if ($validationMessage !== '') {
            throw new ValidationException($validationMessage);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);
        $extension = self::IMAGE_MIME_TO_EXTENSION[$mimeType] ?? null;

        if ($extension === null) {
            throw new ValidationException('The uploaded file type is not supported.');
        }

        $uploadDirectory = dirname(__DIR__, 3) . '/public/uploads';

        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
            throw new ConflictException('Unable to create the upload directory.');
        }

        $fileName = $prefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        $targetPath = $uploadDirectory . '/' . $fileName;

        if (!move_uploaded_file($file->temporaryPath, $targetPath)) {
            throw new ConflictException('The uploaded file could not be saved.');
        }

        return '/uploads/' . $fileName;
    }

    // Formats a byte limit into the MB label shown in upload validation errors.
    private function formatMegabytes(int $bytes): string
    {
        return number_format($bytes / (1024 * 1024), 0);
    }
}
