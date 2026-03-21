<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsUploadedFile;
use App\Models\Event;
use App\Models\Image;
use App\Services\Image\IImageService;
use RuntimeException;

final class CmsEventMediaMapper
{
    private const HERO_IMAGE_TYPE = 'hero_section_bg';
    private const PROMO_THUMBNAIL_IMAGE_TYPE = 'promo_video_thumbnail';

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
    ];

    public function __construct(private IImageService $imageService) {}

    // Validates one uploaded event image selection against the shared CMS rules.
    public function validateImageUpload(CmsUploadedFile $file, string $label): string
    {
        return $this->validateUploadedFile($file, $label, self::IMAGE_MIME_TO_EXTENSION, 5 * 1024 * 1024);
    }

    // Validates one uploaded event video selection against the shared CMS rules.
    public function validateVideoUpload(CmsUploadedFile $file, string $label): string
    {
        return $this->validateUploadedFile($file, $label, self::VIDEO_MIME_TO_EXTENSION, 50 * 1024 * 1024);
    }

    // Resolves the stored media paths after applying any uploaded event assets.
    public function resolveMediaPaths(CmsEventFormInput $input, ?Event $existingEvent): array
    {
        $heroImage = $existingEvent?->hero_image ?? $input->heroImage;
        $promoVideoUrl = $existingEvent?->promo_video_url ?? $input->promoVideoUrl;
        $promoVideoThumbnail = $existingEvent?->promo_video_thumbnail ?? $input->promoVideoThumbnail;

        if ($input->heroImageUpload->hasUpload()) {
            $heroImage = $this->storeUploadedFile($input->heroImageUpload, 'event-hero', self::IMAGE_MIME_TO_EXTENSION, 5 * 1024 * 1024, 'hero image');
        }

        if ($input->promoVideoUpload->hasUpload()) {
            $promoVideoUrl = $this->storeUploadedFile($input->promoVideoUpload, 'event-video', self::VIDEO_MIME_TO_EXTENSION, 50 * 1024 * 1024, 'promo video');
        }

        if ($input->promoVideoThumbnailUpload->hasUpload()) {
            $promoVideoThumbnail = $this->storeUploadedFile($input->promoVideoThumbnailUpload, 'event-video-thumb', self::IMAGE_MIME_TO_EXTENSION, 5 * 1024 * 1024, 'promo video thumbnail');
        }

        return [
            'heroImage' => trim((string) $heroImage),
            'promoVideoUrl' => trim((string) $promoVideoUrl),
            'promoVideoThumbnail' => trim((string) $promoVideoThumbnail),
        ];
    }

    // Syncs the shared images table with the event hero and promo thumbnail uploads.
    public function syncSharedEventImages(Event $event, array $mediaPaths): void
    {
        if ($event->id === null) {
            return;
        }

        $this->replaceSharedImageType($event->id, self::HERO_IMAGE_TYPE, $mediaPaths['heroImage'], $event->title !== '' ? $event->title . ' hero image' : null);
        $this->replaceSharedImageType($event->id, self::PROMO_THUMBNAIL_IMAGE_TYPE, $mediaPaths['promoVideoThumbnail'], $event->title !== '' ? $event->title . ' promo thumbnail' : null);
    }

    // Replaces one shared event image type so the shared DB stays aligned with the event row.
    private function replaceSharedImageType(int $eventId, string $imageType, string $publicPath, ?string $altText): void
    {
        foreach ($this->imageService->findByEventAndTypes($eventId, [$imageType]) as $existingImage) {
            $this->imageService->delete($existingImage->id);
        }

        if ($publicPath === '') {
            return;
        }

        $path = (string) parse_url($publicPath, PHP_URL_PATH);
        $fileName = basename($path !== '' ? $path : $publicPath);

        if ($fileName === '') {
            return;
        }

        $this->imageService->create(new Image(id: 0, eventId: $eventId, fileName: $fileName, imageType: $imageType, altText: $altText, sortOrder: 1));
    }

    // Validates one uploaded file selection for the event CMS form.
    private function validateUploadedFile(CmsUploadedFile $file, string $label, array $allowedMimeTypes, int $maxSize): string
    {
        if (!$file->hasUpload()) {
            return '';
        }
        if ($file->errorCode !== UPLOAD_ERR_OK) {
            return 'The ' . $label . ' upload failed. Please try again.';
        }
        if ($file->size <= 0 || $file->size > $maxSize) {
            return 'The ' . $label . ' must be smaller than ' . number_format($maxSize / (1024 * 1024), 0) . ' MB.';
        }
        if ($file->temporaryPath === '' || !is_uploaded_file($file->temporaryPath)) {
            return 'The ' . $label . ' upload is not valid.';
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);

        return isset($allowedMimeTypes[$mimeType]) ? '' : 'The selected ' . $label . ' type is not supported.';
    }

    // Stores one uploaded event asset and returns the public path used by the frontend.
    private function storeUploadedFile(CmsUploadedFile $file, string $prefix, array $allowedMimeTypes, int $maxSize, string $label): string
    {
        $validationMessage = $this->validateUploadedFile($file, $label, $allowedMimeTypes, $maxSize);
        if ($validationMessage !== '') {
            throw new RuntimeException($validationMessage);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);
        $extension = $allowedMimeTypes[$mimeType] ?? null;
        if ($extension === null) {
            throw new RuntimeException('The uploaded file type is not supported.');
        }

        $uploadDirectory = dirname(__DIR__, 4) . '/public/uploads';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
            throw new RuntimeException('Unable to create the upload directory.');
        }

        $fileName = $prefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        $targetPath = $uploadDirectory . '/' . $fileName;
        if (!move_uploaded_file($file->temporaryPath, $targetPath)) {
            throw new RuntimeException('The uploaded file could not be saved.');
        }

        return '/uploads/' . $fileName;
    }
}