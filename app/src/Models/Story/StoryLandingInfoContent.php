<?php

namespace App\Models\Story;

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

    // Builds the new Story info section from the legacy Story about payload until the CMS data is split.
    public static function fromLegacyAboutContent(StoryLandingAboutContent $aboutContent): self
    {
        return new self(
            expectTitle: $aboutContent->expectTitle,
            expectBody: $aboutContent->expectBody,
            budgetTitle: $aboutContent->budgetTitle,
            budgetBody: $aboutContent->budgetBody,
            buttonLabel: $aboutContent->secondaryButtonLabel,
            buttonHref: $aboutContent->secondaryButtonHref,
            galleryImage1: $aboutContent->galleryImage1,
            galleryImage1Alt: $aboutContent->galleryImage1Alt,
            galleryImage2: $aboutContent->galleryImage2,
            galleryImage2Alt: $aboutContent->galleryImage2Alt,
            galleryImage3: $aboutContent->galleryImage3,
            galleryImage3Alt: $aboutContent->galleryImage3Alt,
            galleryImage4: $aboutContent->galleryImage4,
            galleryImage4Alt: $aboutContent->galleryImage4Alt,
        );
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}