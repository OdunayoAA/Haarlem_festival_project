<?php

namespace App\Models\Public\Page;

final class StoryLandingInfoContent
{
    public function __construct(
        public string $expectTitle = '',
        public string $expectBody = '',
        public string $budgetTitle = '',
        public string $budgetBody = '',
        public string $buttonLabel = '',
        public string $buttonHref = '',
        public string $galleryImage1 = '',
        public string $galleryImage1Alt = '',
        public string $galleryImage2 = '',
        public string $galleryImage2Alt = '',
        public string $galleryImage3 = '',
        public string $galleryImage3Alt = '',
        public string $galleryImage4 = '',
        public string $galleryImage4Alt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored Story info payload into the typed landing info content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            expectTitle: self::stringValue($payload['expectTitle'] ?? null),
            expectBody: self::stringValue($payload['expectBody'] ?? null),
            budgetTitle: self::stringValue($payload['budgetTitle'] ?? null),
            budgetBody: self::stringValue($payload['budgetBody'] ?? null),
            buttonLabel: self::stringValue($payload['buttonLabel'] ?? null),
            buttonHref: self::stringValue($payload['buttonHref'] ?? null),
            galleryImage1: self::stringValue($payload['galleryImage1'] ?? null),
            galleryImage1Alt: self::stringValue($payload['galleryImage1Alt'] ?? null),
            galleryImage2: self::stringValue($payload['galleryImage2'] ?? null),
            galleryImage2Alt: self::stringValue($payload['galleryImage2Alt'] ?? null),
            galleryImage3: self::stringValue($payload['galleryImage3'] ?? null),
            galleryImage3Alt: self::stringValue($payload['galleryImage3Alt'] ?? null),
            galleryImage4: self::stringValue($payload['galleryImage4'] ?? null),
            galleryImage4Alt: self::stringValue($payload['galleryImage4Alt'] ?? null),
        );
    }

    // Normalizes one stored Story info payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
