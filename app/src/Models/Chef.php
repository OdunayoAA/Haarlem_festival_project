<?php

namespace App\Models;

final class Chef
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
    ) {}
}
