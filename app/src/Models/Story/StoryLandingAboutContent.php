<?php

namespace App\Models\Story;

final class StoryLandingAboutContent
{
    public function __construct(
        public string $chipLabel = '',
        public string $body = '',
        public string $paragraphOne = '',
        public string $paragraphTwo = '',
        public string $mainImageCaption = '',
        public string $primaryButtonLabel = '',
        public string $primaryButtonHref = '',
        public string $secondaryButtonLabel = '',
        public string $secondaryButtonHref = '',
        public string $expectTitle = '',
        public string $expectBody = '',
        public string $budgetTitle = '',
        public string $budgetBody = '',
        public string $imageAlt = '',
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
    public static function fromPayload(array $payload): self
    {
        return new self(
            chipLabel: self::stringValue($payload['chipLabel'] ?? null),
            body: self::stringValue($payload['body'] ?? null),
            paragraphOne: self::stringValue($payload['paragraphOne'] ?? null),
            paragraphTwo: self::stringValue($payload['paragraphTwo'] ?? null),
            mainImageCaption: self::stringValue($payload['mainImageCaption'] ?? null),
            primaryButtonLabel: self::stringValue($payload['buttonLabel'] ?? null),
            primaryButtonHref: self::stringValue($payload['buttonHref'] ?? null),
            secondaryButtonLabel: self::stringValue($payload['secondaryButtonLabel'] ?? null),
            secondaryButtonHref: self::stringValue($payload['secondaryButtonHref'] ?? null),
            expectTitle: self::stringValue($payload['expectTitle'] ?? null),
            expectBody: self::stringValue($payload['expectBody'] ?? null),
            budgetTitle: self::stringValue($payload['budgetTitle'] ?? null),
            budgetBody: self::stringValue($payload['budgetBody'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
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

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
