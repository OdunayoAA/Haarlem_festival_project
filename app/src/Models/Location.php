<?php

namespace App\Models;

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

    public function hasCoordinates(): bool
    {
        return $this->lat !== null && $this->lng !== null;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id:      (int)$row['id'],
            name:    (string)$row['name'],
            address: $row['address'] ?? null,
            city:    $row['city']    ?? null,
            lat:     isset($row['lat']) ? (float)$row['lat'] : null,
            lng:     isset($row['lng']) ? (float)$row['lng'] : null,
        );
    }
}