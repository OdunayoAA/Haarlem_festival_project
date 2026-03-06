<?php

namespace App\Models;

class Session {
    public function __construct(
        public readonly int     $id,
        public readonly int     $eventId,
        public readonly string  $startTime,
        public readonly string  $endTime,
        public readonly int     $totalSeats,
        public readonly int     $availableSeats,
    ) {}
}