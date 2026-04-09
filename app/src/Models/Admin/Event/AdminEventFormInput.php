<?php

namespace App\Models\Admin\Event;

use App\Models\Admin\Content\AdminUploadedFile;

final class AdminEventFormInput
{
    /**
     * @param AdminEventSessionInput[] $sessions
     * @param AdminEventMediaInput[] $media
     */
    public function __construct(
        public readonly int $eventTypeId,
        public readonly string $title,
        public readonly string $description,
        public readonly string $heroImage,
        public readonly string $promoVideoUrl,
        public readonly string $promoVideoThumbnail,
        public readonly array $sessions,
        public readonly array $media,
        public readonly AdminUploadedFile $heroImageUpload = new AdminUploadedFile(),
        public readonly AdminUploadedFile $promoVideoUpload = new AdminUploadedFile(),
        public readonly AdminUploadedFile $promoVideoThumbnailUpload = new AdminUploadedFile(),
    ) {}

    public function derivedSlug(): string
    {
        $value = strtolower(trim($this->title));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim($value, '-');
    }
}
