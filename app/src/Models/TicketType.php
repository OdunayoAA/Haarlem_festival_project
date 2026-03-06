<?php

namespace App\Models;

final class TicketType
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
        public bool $is_all_access = false,
    ) {}
}
