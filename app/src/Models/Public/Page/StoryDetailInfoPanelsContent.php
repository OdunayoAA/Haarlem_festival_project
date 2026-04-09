<?php

namespace App\Models\Public\Page;

final class StoryDetailInfoPanelsContent
{
    public function __construct(
        public string $leftInfoTitle = '',
        public string $leftInfoBody = '',
        public string $leftInfoNote = '',
        public string $rightInfoTitle = '',
        public string $rightInfoBody = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
            leftInfoTitle: self::stringValue($payload['leftInfoTitle'] ?? null),
            leftInfoBody: self::stringValue($payload['leftInfoBody'] ?? null),
            leftInfoNote: self::stringValue($payload['leftInfoNote'] ?? null),
            rightInfoTitle: self::stringValue($payload['rightInfoTitle'] ?? null),
            rightInfoBody: self::stringValue($payload['rightInfoBody'] ?? null),
        );
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
