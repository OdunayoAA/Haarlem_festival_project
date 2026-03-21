<?php

namespace App\Models\Story;

final class StoryLandingCardsContent
{
    public function __construct(
        public string $introBody = '',
        public string $filtersLabel = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored Story cards payload into the typed landing cards content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            introBody: self::stringValue($payload['introBody'] ?? null),
            filtersLabel: self::stringValue($payload['filtersLabel'] ?? null),
        );
    }

    // Normalizes one stored Story cards payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}