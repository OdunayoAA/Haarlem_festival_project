<?php

namespace App\ViewModels\History;

use App\Models\PageSection;

final class HistoryLocationsViewModel
{
    /**
     * @param HistoryLocationCardViewModel[] $locations
     */
    public function __construct(
        public readonly array $locations,
        public readonly float $defaultLat,
        public readonly float $defaultLng,
    ) {}

    public static function fromSection(PageSection $section): self
    {
        $data = self::decodeContent($section->content);
        $rawLocations = $data['locations'] ?? [];
        $basePath = '/assets/history/';

        $locations = array_map(
            fn(array $loc): HistoryLocationCardViewModel => HistoryLocationCardViewModel::fromArray($loc, $basePath),
            $rawLocations
        );

        $defaultLat = !empty($locations) ? $locations[0]->lat : 52.3814;
        $defaultLng = !empty($locations) ? $locations[0]->lng : 4.6368;

        return new self(
            locations:  $locations,
            defaultLat: $defaultLat,
            defaultLng: $defaultLng,
        );
    }

    private static function decodeContent(?string $content): array
    {
        $text = trim((string) $content);
        if ($text === '' || !str_starts_with($text, '{')) {
            return [];
        }
        $decoded = json_decode($text, true);
        return is_array($decoded) ? $decoded : [];
    }
}
