<?php

namespace App\ViewModels\Admin\Artists;

use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class ArtistIndexViewModel
{
    /**
     * @param ArtistListItemViewModel[] $items
     * @param AdminSelectOptionViewModel[] $typeOptions
     */
    public function __construct(
        public readonly array $items,
        public readonly array $typeOptions,
        public readonly string $selectedType,
        public readonly string $search,
        public readonly int $totalArtists,
    ) {}
}