<?php

namespace App\ViewModels\Admin\Locations;

use App\Models\Database\Venue\Location;

final class LocationListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $address,
        public readonly string $city,
        public readonly string $fullAddress,
        public readonly string $editUrl,
        public readonly string $deleteAction,
    ) {}

    // Builds one location list item viewmodel from the shared location model. //
    public static function fromLocation(Location $location): self
    {
        return new self(
            id: $location->id,
            name: $location->name,
            address: (string) ($location->address ?? ''),
            city: (string) ($location->city ?? ''),
            fullAddress: $location->fullAddress(),
            editUrl: '/admin/locations/' . $location->id . '/edit',
            deleteAction: '/admin/locations/' . $location->id . '/delete',
        );
    }
}
