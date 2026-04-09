<?php

namespace App\Models\Database\Venue;

class Location
{
    public function __construct(
        public readonly int     $id,
        public readonly string  $name,
        public readonly ?string $address,
        public readonly ?string $city,
        public readonly ?float  $lat = null,
        public readonly ?float  $lng = null,
    ) {}

    public function fullAddress(): string
    {
        return implode(', ', array_filter([$this->address, $this->city]));
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id:      (int)$row['id'],
            name:    (string)$row['name'],
            address: $row['address'] ?? null,
            city:    $row['city']    ?? null,
            lat:     isset($row['lat'])  && $row['lat']  !== null ? (float)$row['lat']  : null,
            lng:     isset($row['lng'])  && $row['lng']  !== null ? (float)$row['lng']  : null,
        );
    }
}