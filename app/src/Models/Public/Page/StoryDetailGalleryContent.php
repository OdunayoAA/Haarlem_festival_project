<?php

namespace App\Models\Public\Page;

final class StoryDetailGalleryContent
{
    public function __construct(
        public string $galleryImage1 = '',
        public string $galleryImage1Alt = '',
        public string $galleryImage2 = '',
        public string $galleryImage2Alt = '',
        public string $galleryImage3 = '',
        public string $galleryImage3Alt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored Story gallery payload into the typed detail gallery content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            galleryImage1: self::stringValue($payload['galleryImage1'] ?? null),
            galleryImage1Alt: self::stringValue($payload['galleryImage1Alt'] ?? null),
            galleryImage2: self::stringValue($payload['galleryImage2'] ?? null),
            galleryImage2Alt: self::stringValue($payload['galleryImage2Alt'] ?? null),
            galleryImage3: self::stringValue($payload['galleryImage3'] ?? null),
            galleryImage3Alt: self::stringValue($payload['galleryImage3Alt'] ?? null),
        );
    }

    // Normalizes one stored Story gallery payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
