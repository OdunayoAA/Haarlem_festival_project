<?php

namespace App\ViewModels\History;

use App\Models\Public\Page\HistoryLocationCard;
use App\Models\Public\Page\HistoryLocationsSectionData;
use App\ViewModels\Page\PublicPageSectionViewModel;

/**
 * View-facing contract for the History landing locations strip.
 *
 * Wraps the typed location cards with view-only concerns (default map centre,
 * button label, asset base path) so the partial stays free of inline JSON
 * decoding and ad-hoc fallbacks.
 */
final class HistoryLocationsViewModel
{
    private const ASSETS_BASE_PATH = '/assets/history/';
    private const DEFAULT_VIEW_BUTTON_LABEL = 'View Venue';
    private const DEFAULT_MAP_CENTER_LAT = 52.3814;
    private const DEFAULT_MAP_CENTER_LNG = 4.6368;
    private const DEFAULT_MAP_CENTER_ZOOM = 15;

    /**
     * @param HistoryLocationCard[] $locations
     */
    public function __construct(
        public readonly array  $locations,
        public readonly string $viewButtonLabel,
        public readonly float  $defaultLat,
        public readonly float  $defaultLng,
        public readonly int    $defaultZoom,
    ) {}

    /**
     * Builds the view model from the shared public section wrapper.
     */
    public static function fromSection(PublicPageSectionViewModel $section): self
    {
        $cards = self::resolveCards($section);
        $payload = self::decodePayload($section->content);
        $first = $cards[0] ?? null;

        return new self(
            locations: $cards,
            viewButtonLabel: self::resolveViewButtonLabel($payload),
            defaultLat: self::resolveDefaultLat($first),
            defaultLng: self::resolveDefaultLng($first),
            defaultZoom: self::resolveDefaultZoom($first),
        );
    }

    /**
     * Returns true when at least one card carries usable map coordinates.
     */
    public function hasAnyMappedVenue(): bool
    {
        foreach ($this->locations as $location) {
            if ($location->hasMap) {
                return true;
            }
        }

        return false;
    }

    /**
     * Returns the resolved venue image URL, preferring already-public paths.
     */
    public function locationImageUrl(HistoryLocationCard $location): string
    {
        $image = trim($location->imageUrl);

        if ($image === '') {
            return '';
        }

        if (str_starts_with($image, '/') || str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        return self::ASSETS_BASE_PATH . $image;
    }

    /**
     * Reads the cards attached to the section by the data mapper.
     *
     * @return HistoryLocationCard[]
     */
    private static function resolveCards(PublicPageSectionViewModel $section): array
    {
        $data = $section->data;

        if ($data instanceof HistoryLocationsSectionData) {
            return $data->locations;
        }

        if (is_array($section->locations ?? null)) {
            return array_values(array_filter(
                $section->locations,
                static fn($card): bool => $card instanceof HistoryLocationCard,
            ));
        }

        return [];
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
     * Reads the optional view button label from the stored CMS payload.
     *
     * @param array<string, mixed> $payload
     */
    private static function resolveViewButtonLabel(array $payload): string
    {
        $label = trim((string) ($payload['viewButtonLabel'] ?? ''));

        return $label !== '' ? $label : self::DEFAULT_VIEW_BUTTON_LABEL;
    }

    /**
     * Picks the initial map latitude from the first mapped venue or the default centre.
     */
    private static function resolveDefaultLat(?HistoryLocationCard $first): float
    {
        return $first !== null && $first->hasMap ? $first->lat : self::DEFAULT_MAP_CENTER_LAT;
    }

    /**
     * Picks the initial map longitude from the first mapped venue or the default centre.
     */
    private static function resolveDefaultLng(?HistoryLocationCard $first): float
    {
        return $first !== null && $first->hasMap ? $first->lng : self::DEFAULT_MAP_CENTER_LNG;
    }

    /**
     * Picks the initial map zoom from the first mapped venue or the default centre.
     */
    private static function resolveDefaultZoom(?HistoryLocationCard $first): int
    {
        return $first !== null && $first->hasMap ? $first->zoom : self::DEFAULT_MAP_CENTER_ZOOM;
    }
}
