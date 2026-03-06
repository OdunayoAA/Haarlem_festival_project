<?php

namespace App\Models;

final class Session
{
    public function __construct(
        public ?int $id = null,
        public int $event_id = 0,
        public int $location_id = 0,
        public ?int $hall_id = null,
        public ?int $chef_id = null,
        public string $session_date = '',
        public string $start_time = '',
        public string $end_time = '',
        public ?string $language = null,
        public int $total_seats = 0,
        public int $available_seats = 0,
        public ?string $remarks = null,
        public ?string $created_at = null,
    ) {}
}
