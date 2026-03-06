<?php

namespace App\Models;

final class Location
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
        public ?string $address = null,
        public ?string $city = null,
    ) {}
}
