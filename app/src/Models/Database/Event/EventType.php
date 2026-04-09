<?php

namespace App\Models\Database\Event;

final class EventType
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
    ) {}
}
