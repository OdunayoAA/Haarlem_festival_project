<?php

namespace App\Models\Story;

final class StoryLandingAboutContent
{
    public function __construct(
        public string $body = '',
        public string $paragraphOne = '',
        public string $paragraphTwo = '',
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
            paragraphOne: self::stringValue($payload['paragraphOne'] ?? null),
            paragraphTwo: self::stringValue($payload['paragraphTwo'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
        );
    }

    // Normalizes one stored Story about payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}