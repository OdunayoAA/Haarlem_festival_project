<?php

namespace App\Models\Public\Page;

final class StoryLandingHeroContent
{
    public function __construct(
        public string $eyebrow = '',
        public string $subline = '',
        public string $subtitle = '',
        public string $imageAlt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored Story hero payload into the typed landing hero content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            eyebrow: self::stringValue($payload['eyebrow'] ?? null),
            subline: self::stringValue($payload['subline'] ?? null),
            subtitle: self::stringValue($payload['subtitle'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
        );
    }

    // Normalizes one stored Story hero payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
