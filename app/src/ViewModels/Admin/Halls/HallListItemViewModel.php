<?php

namespace App\ViewModels\Admin\Halls;

use App\Models\Database\Venue\Hall;

final class HallListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $locationName,
        public readonly int $capacity,
        public readonly string $editUrl,
        public readonly string $deleteAction,
    ) {}

    // Builds one hall list item viewmodel from the shared hall model and resolved location label. //
    public static function fromHall(Hall $hall, string $locationName): self
    {
        return new self(
            id: (int) $hall->id,
            name: $hall->name,
            locationName: $locationName,
            capacity: $hall->capacity,
            editUrl: '/admin/halls/' . $hall->id . '/edit',
            deleteAction: '/admin/halls/' . $hall->id . '/delete',
        );
    }
}
