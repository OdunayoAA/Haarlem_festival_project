<?php

namespace App\ViewModels\Admin\Halls;

use App\Models\Database\Venue\Hall;
use App\Models\Database\Venue\Location;

final class HallIndexViewModel
{
    /**
     * @param HallListItemViewModel[] $items
     */
    public function __construct(
        public readonly array $items,
        public readonly int $totalHalls,
    ) {}

    /**
     * @param Hall[] $halls
     * @param Location[] $locations
     */
    // Builds the hall library viewmodel from the shared hall records and their locations.
    public static function fromData(array $halls, array $locations): self
    {
        $locationLabels = self::buildLocationLabels($locations);
        $items = array_map(
            static fn(Hall $hall): HallListItemViewModel => HallListItemViewModel::fromHall(
                $hall,
                $locationLabels[$hall->location_id] ?? 'Unknown location'
            ),
            $halls
        );

        return new self(
            items: $items,
            totalHalls: count($items),
        );
    }

    // Builds the empty hall library state used when the CMS query fails.
    public static function empty(): self
    {
        return new self(
            items: [],
            totalHalls: 0,
        );
    }

    /**
     * @param Location[] $locations
     * @return array<int, string>
     */
    // Builds the location label map used by the hall library rows.
    private static function buildLocationLabels(array $locations): array
    {
        $labels = [];

        foreach ($locations as $location) {
            $labels[$location->id] = $location->name;
        }

        return $labels;
    }
}
