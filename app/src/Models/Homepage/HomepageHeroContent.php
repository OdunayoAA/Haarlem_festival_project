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
    public static function fromPayload(array $payload): self
    {
        return new self(
            kicker: self::firstNonEmpty([
                self::stringValue($payload['kicker'] ?? null),
                self::stringValue($payload['eyebrow'] ?? null),
            ]),
            subtitle: self::stringValue($payload['subtitle'] ?? null),
            subline: self::stringValue($payload['subline'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
        );
    }

    /**
     * @param array<int, string> $values
     */
    private static function firstNonEmpty(array $values): string
    {
        foreach ($values as $value) {
            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}