<?php

namespace App\ViewModels\History;

use App\ViewModels\Page\PublicPageSectionViewModel;

/**
 * View-facing contract for the History detail-page location section.
 *
 * Wraps the section title, body prose, and map coordinates so the partial
 * stays free of inline JSON decoding and numeric-cast handling.
 */
final class HistoryDetailLocationViewModel
{
    private const DEFAULT_LAT = 52.3814;
    private const DEFAULT_LNG = 4.6368;
    private const DEFAULT_ZOOM = 19;

    /**
     * @param string[] $bodyLines
     */
    public function __construct(
        public readonly string $title,
        public readonly array  $bodyLines,
        public readonly float  $lat,
        public readonly float  $lng,
        public readonly int    $zoom,
    ) {}

    /**
     * Builds the view model from the shared public section wrapper.
     */
    public static function fromSection(PublicPageSectionViewModel $section): self
    {
        $payload = self::decodePayload($section->content);

        return new self(
            title: trim((string) ($section->title ?? '')),
            bodyLines: self::splitBodyLines((string) ($payload['body'] ?? '')),
            lat: self::coordinateValue($payload['lat'] ?? null, self::DEFAULT_LAT),
            lng: self::coordinateValue($payload['lng'] ?? null, self::DEFAULT_LNG),
            zoom: self::zoomValue($payload['zoom'] ?? null),
        );
    }

    /**
     * Decodes a JSON section payload into an associative array.
     *
     * @return array<string, mixed>
     */
    private static function decodePayload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Splits the stored body prose into the displayable list of paragraphs.
     *
     * @return string[]
     */
    private static function splitBodyLines(string $body): array
    {
        $lines = [];

        foreach (explode("\n", $body) as $rawLine) {
            $line = trim($rawLine);

            if ($line !== '') {
                $lines[] = $line;
            }
        }

        return $lines;
    }

    /**
     * Casts a stored coordinate that may have been written as int, float, or string.
     */
    private static function coordinateValue(mixed $value, float $fallback): float
    {
        if (!is_numeric($value)) {
            return $fallback;
        }

        return (float) $value;
    }

    /**
     * Casts a stored zoom value, falling back to the default venue zoom.
     */
    private static function zoomValue(mixed $value): int
    {
        if (!is_numeric($value)) {
            return self::DEFAULT_ZOOM;
        }

        return (int) $value;
    }
}
