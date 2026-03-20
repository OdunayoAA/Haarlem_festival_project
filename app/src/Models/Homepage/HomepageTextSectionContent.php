<?php

namespace App\Models\Homepage;

final class HomepageTextSectionContent
{
    public function __construct(
        public string $kicker = '',
        public string $title = '',
        public string $body = '',
        public string $buttonLabel = '',
        public string $buttonHref = '',
        public string $imageAlt = '',
        public string $tag = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload, string $title = ''): self
    {
        return new self(
            kicker: self::firstNonEmpty([
                self::stringValue($payload['kicker'] ?? null),
                self::stringValue($payload['tag'] ?? null),
            ]),
            title: trim($title),
            body: self::firstNonEmpty([
                self::stringValue($payload['bodyHtml'] ?? null),
                self::stringValue($payload['body'] ?? null),
            ]),
            buttonLabel: self::stringValue($payload['buttonLabel'] ?? null),
            buttonHref: self::stringValue($payload['buttonHref'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
            tag: self::stringValue($payload['tag'] ?? null),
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
