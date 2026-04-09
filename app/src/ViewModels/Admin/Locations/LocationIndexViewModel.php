<?php

namespace App\ViewModels\Admin\Locations;

use App\Models\Database\Venue\Location;

final class LocationIndexViewModel
{
    /**
     * @param LocationListItemViewModel[] $items
     */
    public function __construct(
        public readonly array $items,
        public readonly int $totalLocations,
    ) {}

    /**
     * @param Location[] $locations
     */
    // Builds the location library viewmodel from the shared location records.
    public static function fromLocations(array $locations): self
    {
        $items = array_map(
            static fn(Location $location): LocationListItemViewModel => LocationListItemViewModel::fromLocation($location),
            $locations
        );

        return new self(
            items: $items,
            totalLocations: count($items),
        );
    }

    // Builds the empty location library state used when the CMS query fails.
    public static function empty(): self
    {
        return new self(
            items: [],
            totalLocations: 0,
        );
    }
}
