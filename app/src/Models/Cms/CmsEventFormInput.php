<?php

namespace App\Models\Cms;

use App\Models\Event;

final class CmsEventFormInput
{
    public function __construct(
        public readonly ?int $eventTypeId = null,
        public readonly string $title = '',
        public readonly string $description = '',
        public readonly string $heroImage = '',
        public readonly string $promoVideoUrl = '',
        public readonly string $promoVideoThumbnail = '',
        public readonly CmsUploadedFile $heroImageUpload = new CmsUploadedFile(),
        public readonly CmsUploadedFile $promoVideoUpload = new CmsUploadedFile(),
        public readonly CmsUploadedFile $promoVideoThumbnailUpload = new CmsUploadedFile(),
    ) {}

    // Creates an empty event form input for the admin create screen.
    public static function empty(): self
    {
        return new self();
    }

    // Builds typed event form input from the admin request body and uploaded files.
    public static function fromRequest(array $request, array $files = []): self
    {
        return new self(
            eventTypeId: self::parseNullableInt($request['event_type_id'] ?? null),
            title: trim((string) ($request['title'] ?? '')),
            description: trim((string) ($request['description'] ?? '')),
            heroImage: trim((string) ($request['current_hero_image'] ?? '')),
            promoVideoUrl: trim((string) ($request['current_promo_video_url'] ?? '')),
            promoVideoThumbnail: trim((string) ($request['current_promo_video_thumbnail'] ?? '')),
            heroImageUpload: CmsUploadedFile::fromArray($files['hero_image_upload'] ?? null),
            promoVideoUpload: CmsUploadedFile::fromArray($files['promo_video_upload'] ?? null),
            promoVideoThumbnailUpload: CmsUploadedFile::fromArray($files['promo_video_thumbnail_upload'] ?? null),
        );
    }

    // Builds typed event form input from the stored event model when editing.
    public static function fromEvent(Event $event): self
    {
        return new self(
            eventTypeId: $event->event_type_id,
            title: $event->title,
            description: trim((string) ($event->description ?? '')),
            heroImage: trim((string) ($event->hero_image ?? '')),
            promoVideoUrl: trim((string) ($event->promo_video_url ?? '')),
            promoVideoThumbnail: trim((string) ($event->promo_video_thumbnail ?? '')),
        );
    }

    // Builds the shared slug preview from the current event title.
    public function derivedSlug(): string
    {
        $slug = strtolower($this->title);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        return trim($slug, '-');
    }

    // Parses a nullable integer value from the event form.
    private static function parseNullableInt(mixed $value): ?int
    {
        $stringValue = trim((string) $value);

        if ($stringValue === '' || !ctype_digit($stringValue)) {
            return null;
        }

        return (int) $stringValue;
    }
}
