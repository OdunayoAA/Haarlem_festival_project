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
        public string $experienceEyebrow = '',
        public string $statsDaysLabel = '',
        public string $statsEventsLabel = '',
        public string $statsVenuesLabel = '',
        public string $locationsTitle = '',
        public string $locationsSubtitle = '',
        public string $locationsFilterHeading = '',
        public string $locationsFilterHelp = '',
        public string $locationsAllLabel = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored homepage about payload into the typed about content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            body: self::stringValue($payload['body'] ?? null),
            featureTitle: self::stringValue($payload['featureTitle'] ?? null),
            featureBody: self::stringValue($payload['featureBody'] ?? null),
            featureButtonLabel: self::stringValue($payload['featureButtonLabel'] ?? null),
            featureButtonHref: self::stringValue($payload['featureButtonHref'] ?? null),
            experienceEyebrow: self::stringValue($payload['experienceEyebrow'] ?? null),
            statsDaysLabel: self::stringValue($payload['statsDaysLabel'] ?? null),
            statsEventsLabel: self::stringValue($payload['statsEventsLabel'] ?? null),
            statsVenuesLabel: self::stringValue($payload['statsVenuesLabel'] ?? null),
            locationsTitle: self::stringValue($payload['locationsTitle'] ?? null),
            locationsSubtitle: self::stringValue($payload['locationsSubtitle'] ?? null),
            locationsFilterHeading: self::stringValue($payload['locationsFilterHeading'] ?? null),
            locationsFilterHelp: self::stringValue($payload['locationsFilterHelp'] ?? null),
            locationsAllLabel: self::stringValue($payload['locationsAllLabel'] ?? null),
        );
    }

    // Normalizes one stored homepage about payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
