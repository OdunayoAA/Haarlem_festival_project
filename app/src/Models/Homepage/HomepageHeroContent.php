<?php

namespace App\Models\Homepage;

final class HomepageHeroContent
{
    public function __construct(
        public string $kicker = '',
        public string $subtitle = '',
        public string $imageAlt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
            kicker: self::stringValue($payload['kicker'] ?? null),
            subtitle: self::stringValue($payload['subtitle'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
        );
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
