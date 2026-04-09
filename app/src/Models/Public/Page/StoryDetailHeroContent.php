<?php

namespace App\Models\Public\Page;

final class StoryDetailHeroContent
{
    public function __construct(
        public string $backLabel = '',
        public string $backHref = '',
        public string $paragraphOne = '',
        public string $paragraphTwo = '',
        public string $paragraphThree = '',
        public string $imageCaption = '',
        public string $reserveLabel = '',
        public string $reserveHref = '',
        public string $imageAlt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored Story hero payload into the typed detail hero content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            backLabel: self::stringValue($payload['backLabel'] ?? null),
            backHref: self::stringValue($payload['backHref'] ?? null),
            paragraphOne: self::stringValue($payload['paragraphOne'] ?? null),
            paragraphTwo: self::stringValue($payload['paragraphTwo'] ?? null),
            paragraphThree: self::stringValue($payload['paragraphThree'] ?? null),
            imageCaption: self::stringValue($payload['imageCaption'] ?? null),
            reserveLabel: self::stringValue($payload['reserveLabel'] ?? null),
            reserveHref: self::stringValue($payload['reserveHref'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
        );
    }

    // Normalizes one stored Story hero payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
