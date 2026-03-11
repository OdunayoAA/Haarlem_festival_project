<?php

namespace App\Models;

final class Hall
{
    public function __construct(
        public ?int $id = null,
        public int $location_id = 0,
        public string $name = '',
        public int $capacity = 0,
    ) {}
}
