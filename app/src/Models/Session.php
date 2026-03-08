<?php

namespace App\Models;

class Session {
   public function __construct(
        public readonly int    $id,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly int    $totalSeats,
        public readonly int    $availableSeats,
    ) {}

    public static function fromRow(array $row): self {
        return new self(
            id:             (int) $row['id'],
            startTime:      $row['start_time'],
            endTime:        $row['end_time'],
            totalSeats:     (int) $row['total_seats'],
            availableSeats: (int) $row['available_seats'],
        );
    }
}