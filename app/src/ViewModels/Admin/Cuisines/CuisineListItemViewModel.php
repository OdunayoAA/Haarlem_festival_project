<?php

namespace App\ViewModels\Admin\Cuisines;

use App\Models\Database\Venue\Cuisine;

final class CuisineListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $editUrl,
        public readonly string $deleteAction,
    ) {}

    // Builds one cuisine list item viewmodel from the shared cuisine model. //
    public static function fromCuisine(Cuisine $cuisine): self
    {
        return new self(
            id: (int) $cuisine->id,
            name: $cuisine->name,
            editUrl: '/admin/cuisines/' . $cuisine->id . '/edit',
            deleteAction: '/admin/cuisines/' . $cuisine->id . '/delete',
        );
    }
}
