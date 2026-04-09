<?php

namespace App\Models\Public\Page;

final class StoryLandingCardsContent
{
    public function __construct(
        public string $introBody = '',
        public string $filtersLabel = '',
        public string $allFilterLabel = '',
        public string $timeLabel = '',
        public string $locationLabel = '',
        public string $cardActionLabel = '',
        public string $bottomCtaEyebrow = '',
        public string $bottomCtaTitle = '',
        public string $bottomCtaBody = '',
        public string $bottomCtaButtonLabel = '',
        public string $bottomCtaButtonHref = '',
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
            allFilterLabel: self::stringValue($payload['allFilterLabel'] ?? null),
            timeLabel: self::stringValue($payload['timeLabel'] ?? null),
            locationLabel: self::stringValue($payload['locationLabel'] ?? null),
            cardActionLabel: self::stringValue($payload['cardActionLabel'] ?? null),
            bottomCtaEyebrow: self::stringValue($payload['bottomCtaEyebrow'] ?? null),
            bottomCtaTitle: self::stringValue($payload['bottomCtaTitle'] ?? null),
            bottomCtaBody: self::stringValue($payload['bottomCtaBody'] ?? null),
            bottomCtaButtonLabel: self::stringValue($payload['bottomCtaButtonLabel'] ?? null),
            bottomCtaButtonHref: self::stringValue($payload['bottomCtaButtonHref'] ?? null),
        );
    }

    // Normalizes one stored Story cards payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
