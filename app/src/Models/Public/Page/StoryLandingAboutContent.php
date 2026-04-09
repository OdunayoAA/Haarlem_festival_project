<?php

namespace App\Models\Public\Page;

final class StoryLandingAboutContent
{
    public function __construct(
        public string $body = '',
        public string $imageCardLabel = '',
        public string $imageAlt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored Story about payload into the typed landing about content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            body: self::stringValue($payload['body'] ?? null),
            imageCardLabel: self::stringValue($payload['imageCardLabel'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
        );
    }

    // Normalizes one stored Story about payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
