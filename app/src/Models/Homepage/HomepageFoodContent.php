<?php

namespace App\Models\Homepage;

final class HomepageFoodContent
{
    public function __construct(
        public string $backgroundWord = '',
        public string $subtitle = '',
        public string $bodyHtml = '',
        public string $buttonLabel = '',
        public string $buttonHref = '',
        public string $imageLeftPath = '',
        public string $imageLeftAlt = '',
        public string $imageRightPath = '',
        public string $imageRightAlt = '',
        public string $floatingImageOnePath = '',
        public string $floatingImageOneAlt = '',
        public string $floatingImageTwoPath = '',
        public string $floatingImageTwoAlt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
            backgroundWord: self::stringValue($payload['bgWord'] ?? null),
            subtitle: self::stringValue($payload['subtitle'] ?? null),
            bodyHtml: self::stringValue($payload['bodyHtml'] ?? null),
            buttonLabel: self::stringValue($payload['buttonLabel'] ?? null),
            buttonHref: self::stringValue($payload['buttonHref'] ?? null),
            imageLeftPath: self::stringValue($payload['imageLeftPath'] ?? null),
            imageLeftAlt: self::stringValue($payload['imageLeftAlt'] ?? null),
            imageRightPath: self::stringValue($payload['imageRightPath'] ?? null),
            imageRightAlt: self::stringValue($payload['imageRightAlt'] ?? null),
            floatingImageOnePath: self::stringValue($payload['floatingImageOnePath'] ?? null),
            floatingImageOneAlt: self::stringValue($payload['floatingImageOneAlt'] ?? null),
            floatingImageTwoPath: self::stringValue($payload['floatingImageTwoPath'] ?? null),
            floatingImageTwoAlt: self::stringValue($payload['floatingImageTwoAlt'] ?? null),
        );
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
