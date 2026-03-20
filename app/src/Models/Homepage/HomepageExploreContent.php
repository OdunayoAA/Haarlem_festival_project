<?php

namespace App\Models\Homepage;

final class HomepageExploreContent
{
    public function __construct(
        public string $kicker = '',
        public string $bodyHtml = '',
        public string $buttonLabel = '',
        public string $buttonHref = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
            kicker: self::stringValue($payload['kicker'] ?? null),
            bodyHtml: self::stringValue($payload['bodyHtml'] ?? null),
            buttonLabel: self::stringValue($payload['buttonLabel'] ?? null),
            buttonHref: self::stringValue($payload['buttonHref'] ?? null),
        );
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
