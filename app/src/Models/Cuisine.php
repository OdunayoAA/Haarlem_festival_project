<?php

namespace App\Models;

final class Cuisine
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
    ) {}
}
