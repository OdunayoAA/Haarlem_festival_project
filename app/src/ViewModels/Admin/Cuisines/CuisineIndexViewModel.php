<?php

namespace App\ViewModels\Admin\Cuisines;

use App\Models\Database\Venue\Cuisine;

final class CuisineIndexViewModel
{
    /**
     * @param CuisineListItemViewModel[] $items
     */
    public function __construct(
        public readonly array $items,
        public readonly int $totalCuisines,
    ) {}

    /**
     * @param Cuisine[] $cuisines
     */
    // Builds the cuisine library viewmodel from the shared cuisine records.
    public static function fromCuisines(array $cuisines): self
    {
        $items = array_map(
            static fn(Cuisine $cuisine): CuisineListItemViewModel => CuisineListItemViewModel::fromCuisine($cuisine),
            $cuisines
        );

        return new self(
            items: $items,
            totalCuisines: count($items),
        );
    }

    // Builds the empty cuisine library state used when the CMS query fails.
    public static function empty(): self
    {
        return new self(
            items: [],
            totalCuisines: 0,
        );
    }
}
