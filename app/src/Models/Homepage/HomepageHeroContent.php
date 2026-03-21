<?php

namespace App\Models\Homepage;

final class HomepageHeroContent
{
    public function __construct(
        public string $kicker = '',
        public string $subtitle = '',
        public string $subline = '',
        public string $imageAlt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored homepage hero payload into the typed hero content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            kicker: self::stringValue($payload['eyebrow'] ?? null),
            subtitle: self::stringValue($payload['subtitle'] ?? null),
            subline: self::stringValue($payload['subline'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
        );
    }

    // Normalizes one stored homepage hero payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}