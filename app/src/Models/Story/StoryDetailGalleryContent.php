<?php

namespace App\Models\Story;

final class StoryDetailGalleryContent
{
    public function __construct(
        public string $galleryImage1 = '',
        public string $galleryImage1Caption = '',
        public string $galleryImage2 = '',
        public string $galleryImage2Caption = '',
        public string $galleryImage3 = '',
        public string $galleryImage3Caption = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored Story gallery payload into the typed detail gallery content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            galleryImage1: self::stringValue($payload['galleryImage1'] ?? null),
            galleryImage1Caption: self::stringValue($payload['galleryImage1Caption'] ?? null),
            galleryImage2: self::stringValue($payload['galleryImage2'] ?? null),
            galleryImage2Caption: self::stringValue($payload['galleryImage2Caption'] ?? null),
            galleryImage3: self::stringValue($payload['galleryImage3'] ?? null),
            galleryImage3Caption: self::stringValue($payload['galleryImage3Caption'] ?? null),
        );
    }

    // Normalizes one stored Story gallery payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}