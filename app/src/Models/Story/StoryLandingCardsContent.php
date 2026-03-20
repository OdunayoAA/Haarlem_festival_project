<?php

namespace App\Models\Story;

final class StoryLandingCardsContent
{
    /**
     * @param string[] $filters
     */
    public function __construct(
        public string $introBody = '',
        public string $filtersLabel = '',
        public array $filters = [],
        public string $promoTitle = '',
        public string $promoBody = '',
        public string $promoButtonLabel = '',
        public string $promoButtonHref = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
            introBody: self::stringValue($payload['introBody'] ?? null),
            filtersLabel: self::stringValue($payload['filtersLabel'] ?? null),
            filters: self::csvValues($payload['filtersCsv'] ?? null),
            promoTitle: self::stringValue($payload['promoTitle'] ?? null),
            promoBody: self::stringValue($payload['promoBody'] ?? null),
            promoButtonLabel: self::stringValue($payload['promoButtonLabel'] ?? null),
            promoButtonHref: self::stringValue($payload['promoButtonHref'] ?? null),
        );
    }

    /**
     * @param string[]|string|null $value
     * @return string[]
     */
    private static function csvValues(array|string|null $value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map(
                static fn(mixed $item): string => self::stringValue($item),
                $value
            ), static fn(string $item): bool => $item !== ''));
        }

        $text = self::stringValue($value);
        if ($text === '') {
            return [];
        }

        return array_values(array_filter(array_map(
            'trim',
            explode(',', $text)
        ), static fn(string $item): bool => $item !== ''));
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
