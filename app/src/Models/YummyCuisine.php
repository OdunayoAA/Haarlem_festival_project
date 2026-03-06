<?php

namespace App\Models;

final class YummyCuisine
{
    public function __construct(
        public int $cuisine_id = 0,
        public int $event_id = 0,
    ) {}
}
