<?php

namespace App\Models;

final class EventType
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
    ) {}
}
