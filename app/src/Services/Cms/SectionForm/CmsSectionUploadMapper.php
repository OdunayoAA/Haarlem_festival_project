<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Cms\CmsUploadedFile;
use App\Exceptions\CmsPageException;

final class CmsSectionUploadMapper
{
    /** @var array<string, string> */
    private const IMAGE_MIME_TO_EXTENSION = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
    ];

    /** @var array<string, string> */
    private const VIDEO_MIME_TO_EXTENSION = [
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
        'video/ogg' => 'ogv',
        'video/quicktime' => 'mov',
    ];

    // Resolves the public preview URL used by the generic section image fields.
    public function resolvePublicImagePath(string $path): string
    {
        return $this->resolvePublicMediaPath($path);
    }

    // Resolves one stored media path into the shared public preview URL used by the CMS.
    public function resolvePublicMediaPath(string $path): string
    {
        $trimmed = trim($path);
        if ($trimmed === '') {
            return '';
        }
        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        $publicRoot = dirname(__DIR__, 4) . '/public';
        $candidates = [
            '/uploads/' . ltrim($trimmed, '/'),
            '/assets/homepage/' . ltrim($trimmed, '/'),
            '/assets/media/' . ltrim($trimmed, '/'),
            '/assets/story/' . ltrim($trimmed, '/'),
            '/assets/jazz/' . ltrim($trimmed, '/'),
            '/assets/yummy/' . ltrim($trimmed, '/'),
            '/assets/dance/' . ltrim($trimmed, '/'),
            '/assets/history/' . ltrim($trimmed, '/'),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($publicRoot . $candidate)) {
                return $candidate;
            }
        }

        return '/uploads/' . ltrim($trimmed, '/');
    }

    // Extracts one uploaded file from the raw PHP files array.
    public function extractUpload(array $files, string $key): CmsUploadedFile
    {
        return CmsUploadedFile::fromArray($files[$key] ?? null);
    }

    // Extracts one nested uploaded file from the raw PHP files array.
    public function extractNestedUpload(array $files, string $group, string $key): CmsUploadedFile
    {
        if (!isset($files[$group]) || !is_array($files[$group])) {
            return new CmsUploadedFile();
        }

        return CmsUploadedFile::fromArray([
            'name' => $files[$group]['name'][$key] ?? '',
            'type' => $files[$group]['type'][$key] ?? '',
            'tmp_name' => $files[$group]['tmp_name'][$key] ?? '',
            'error' => $files[$group]['error'][$key] ?? UPLOAD_ERR_NO_FILE,
            'size' => $files[$group]['size'][$key] ?? 0,
        ]);
    }

    // Stores one uploaded image and returns the shared public path used by the CMS.
    public function storeUploadedImage(CmsUploadedFile $file): string
    {
        if ($file->errorCode !== UPLOAD_ERR_OK) {
            throw new CmsPageException('Image upload failed. Please try again.');
        }
        if ($file->size <= 0 || $file->size > 5 * 1024 * 1024) {
            throw new CmsPageException('Images must be smaller than 5 MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);
        $extension = self::IMAGE_MIME_TO_EXTENSION[$mimeType] ?? null;
        if ($extension === null) {
            throw new CmsPageException('Only JPG, PNG, WEBP, GIF, and SVG images are allowed.');
        }

        return $this->storeUploadedFile($file, $extension, 'The uploaded image could not be saved.');
    }

    // Stores one uploaded video and returns the shared public path used by the CMS.
    public function storeUploadedVideo(CmsUploadedFile $file): string
    {
        if ($file->errorCode !== UPLOAD_ERR_OK) {
            throw new CmsPageException('Video upload failed. Please try again.');
        }
        if ($file->size <= 0 || $file->size > 25 * 1024 * 1024) {
            throw new CmsPageException('Videos must be smaller than 25 MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);
        $extension = self::VIDEO_MIME_TO_EXTENSION[$mimeType] ?? null;
        if ($extension === null) {
            throw new CmsPageException('Only MP4, WEBM, OGV, and MOV videos are allowed.');
        }

        return $this->storeUploadedFile($file, $extension, 'The uploaded video could not be saved.');
    }

    // Stores one validated upload inside the shared CMS uploads directory.
    private function storeUploadedFile(CmsUploadedFile $file, string $extension, string $saveErrorMessage): string
    {
        $uploadDirectory = dirname(__DIR__, 4) . '/public/uploads';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
            throw new CmsPageException('Unable to create the upload directory.');
        }

        $fileName = 'cms-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        $targetPath = $uploadDirectory . '/' . $fileName;
        if (!move_uploaded_file($file->temporaryPath, $targetPath)) {
            throw new CmsPageException($saveErrorMessage);
        }

        return '/uploads/' . $fileName;
    }
}
