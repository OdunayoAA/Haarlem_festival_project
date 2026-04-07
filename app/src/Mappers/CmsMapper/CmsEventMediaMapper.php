<?php

namespace App\Mappers\CmsMapper;

use App\Exceptions\ConflictException;
use App\Exceptions\ValidationException;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventMediaSlotDefinition;
use App\Models\Cms\CmsEventMediaSlotInput;
use App\Models\Cms\CmsUploadedFile;
use App\Models\Event;
use App\Models\Image;
use App\Services\Image\IImageService;

final class CmsEventMediaMapper
{
    private const HERO_IMAGE_TYPE = 'card_image';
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
        return $this->validateUploadedFile($file, $label, self::IMAGE_MIME_TO_EXTENSION, 20 * 1024 * 1024);
    }

    // Validates one uploaded event video selection against the shared CMS rules.
    public function validateVideoUpload(CmsUploadedFile $file, string $label): string
    {
        return $this->validateUploadedFile($file, $label, self::VIDEO_MIME_TO_EXTENSION, 100 * 1024 * 1024);
    }

    // Resolves the stored media paths after applying any uploaded event assets.
    public function resolveMediaPaths(CmsEventFormInput $input, ?Event $existingEvent): array
    {
        $heroImage = $existingEvent?->hero_image ?? $input->heroImage;
        $promoVideoUrl = $existingEvent?->promo_video_url ?? $input->promoVideoUrl;
        $promoVideoThumbnail = $existingEvent?->promo_video_thumbnail ?? $input->promoVideoThumbnail;

        if ($input->heroImageUpload->hasUpload()) {
            $heroImage = $this->storeUploadedFile($input->heroImageUpload, 'event-card', self::IMAGE_MIME_TO_EXTENSION, 20 * 1024 * 1024, 'card image');
        }

        if ($input->promoVideoUpload->hasUpload()) {
            $promoVideoUrl = $this->storeUploadedFile($input->promoVideoUpload, 'event-video', self::VIDEO_MIME_TO_EXTENSION, 100 * 1024 * 1024, 'promo video');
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

    /**
     * @param CmsEventMediaSlotInput[] $mediaSlots
     * @return array<string, string>
     */
    // Resolves the stored image paths for the template-specific event media slots.
    public function resolveSlotPaths(array $mediaSlots): array
    {
        $resolved = [];

        foreach ($mediaSlots as $mediaSlot) {
            $path = trim($mediaSlot->currentValue);

            if ($mediaSlot->upload->hasUpload()) {
                $path = $this->storeUploadedFile($mediaSlot->upload, 'event-media', self::IMAGE_MIME_TO_EXTENSION, 20 * 1024 * 1024, $mediaSlot->imageType);
            }

            $resolved[$mediaSlot->imageType] = trim($path);
        }

        return $resolved;
    }
    /**
     * @param \App\Models\Cms\CmsEventPassFormInput[] $requestedPasses
     * @param \App\Models\Cms\CmsEventPassFormInput[] $existingPasses
     * @return \App\Models\Cms\CmsEventPassFormInput[]
     */
    // Resolves uploaded festival-pass images into the stored pass inputs used by the shared pass editor.
    public function resolvePassInputs(array $requestedPasses, array $existingPasses = []): array
    {
        $existingPassesById = [];

        foreach ($existingPasses as $existingPass) {
            if ($existingPass->id !== null) {
                $existingPassesById[$existingPass->id] = $existingPass;
            }
        }

        $resolvedPasses = [];

        foreach ($requestedPasses as $requestedPass) {
            $existingPass = $requestedPass->id !== null ? ($existingPassesById[$requestedPass->id] ?? null) : null;
            $imageUrl = $existingPass?->imageUrl ?? $requestedPass->imageUrl;

            if ($requestedPass->imageUpload->hasUpload()) {
                $imageUrl = $this->storeUploadedFile($requestedPass->imageUpload, 'event-pass', self::IMAGE_MIME_TO_EXTENSION, 20 * 1024 * 1024, 'festival pass image');
            }

            $resolvedPasses[] = $requestedPass->withImageUrl(trim((string) $imageUrl));
        }

        return $resolvedPasses;
    }

    // Syncs the shared images table with the event hero and promo thumbnail uploads.
    public function syncSharedEventImages(Event $event, array $mediaPaths): void
    {
        if ($event->id === null) {
            return;
        }

        $this->replaceSharedImageType($event->id, self::HERO_IMAGE_TYPE, $mediaPaths['heroImage'], $event->title !== '' ? $event->title . ' card image' : null);
        $this->replaceSharedImageType($event->id, self::PROMO_THUMBNAIL_IMAGE_TYPE, $mediaPaths['promoVideoThumbnail'], $event->title !== '' ? $event->title . ' promo thumbnail' : null);
    }

    /**
     * @param array<string, string> $slotPaths
     */
    // Syncs the template-specific event media slots into the shared images table.
    public function syncEventMediaSlots(Event $event, array $slotPaths): void
    {
        if ($event->id === null) {
            return;
        }

        foreach ($slotPaths as $imageType => $path) {
            $altText = $event->title !== ''
                ? $event->title . ' ' . str_replace('_', ' ', $imageType)
                : null;

            $this->replaceSharedImageType($event->id, $imageType, $path, $altText);
        }
    }

    /**
     * @param CmsEventMediaSlotDefinition[] $mediaSlotDefinitions
     * @return CmsEventMediaSlotInput[]
     */
    // Maps one stored event image set onto the typed event media-slot inputs used by the CMS form.
    public function mapStoredMediaSlots(int $eventId, array $mediaSlotDefinitions): array
    {
        if ($mediaSlotDefinitions === []) {
            return [];
        }

        $imageTypes = array_map(
            static fn(CmsEventMediaSlotDefinition $definition): string => $definition->imageType,
            $mediaSlotDefinitions,
        );
        $imagesByType = [];

        foreach ($this->imageService->findByEventAndTypes($eventId, $imageTypes) as $image) {
            $imagesByType[$image->imageType] = trim((string) $image->fileName);
        }

        $slots = [];

        foreach ($mediaSlotDefinitions as $definition) {
            $slots[] = new CmsEventMediaSlotInput(
                imageType: $definition->imageType,
                currentValue: $imagesByType[$definition->imageType] ?? '',
            );
        }

        return $slots;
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

        $this->imageService->create(new Image(id: 0, eventId: $eventId, fileName: $publicPath, imageType: $imageType, altText: $altText, sortOrder: 1));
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
            throw new ValidationException($validationMessage);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);
        $extension = $allowedMimeTypes[$mimeType] ?? null;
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
}

