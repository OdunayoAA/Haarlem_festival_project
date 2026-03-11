<?php

namespace App\Models;

final class Artist
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
        public ?string $type = null,
    ) {}
}
