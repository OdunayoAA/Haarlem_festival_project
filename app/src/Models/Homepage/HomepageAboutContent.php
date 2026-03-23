<?php

namespace App\Models\Homepage;

final class HomepageAboutContent
{
    public function __construct(
        public string $body = '',
        public string $featureTitle = '',
        public string $featureBody = '',
        public string $featureButtonLabel = '',
        public string $featureButtonHref = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored homepage about payload into the typed about content model.
    public static function fromPayload(array $payload, string $fallbackBody = ''): self
    {
        return new self(
            body: self::firstNonEmpty([
                self::stringValue($payload['body'] ?? null),
                trim($fallbackBody),
            ]),
            featureTitle: self::stringValue($payload['featureTitle'] ?? null),
            featureBody: self::stringValue($payload['featureBody'] ?? null),
            featureButtonLabel: self::stringValue($payload['featureButtonLabel'] ?? null),
            featureButtonHref: self::stringValue($payload['featureButtonHref'] ?? null),
        );
    }

    // Normalizes one stored homepage about payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    /**
     * @param string[] $values
     */
    // Returns the first non-empty homepage about value from one ordered list.
    private static function firstNonEmpty(array $values): string
    {
        foreach ($values as $value) {
            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }
}
