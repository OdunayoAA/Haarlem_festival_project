<?php

namespace App\Models;

final class Session
{
    public string $startTime;
    public string $endTime;
    public int $totalSeats;
    public int $availableSeats;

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
    ) {
        // Legacy aliases used by Yummy section templates.
        $this->startTime = $this->start_time;
        $this->endTime = $this->end_time;
        $this->totalSeats = $this->total_seats;
        $this->availableSeats = $this->available_seats;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int)$row['id'] : null,
            event_id: (int)($row['event_id'] ?? 0),
            location_id: (int)($row['location_id'] ?? 0),
            hall_id: isset($row['hall_id']) ? (int)$row['hall_id'] : null,
            chef_id: isset($row['chef_id']) ? (int)$row['chef_id'] : null,
            session_date: (string)($row['session_date'] ?? ''),
            start_time: (string)($row['start_time'] ?? ''),
            end_time: (string)($row['end_time'] ?? ''),
            language: isset($row['language']) ? (string)$row['language'] : null,
            total_seats: (int)($row['total_seats'] ?? 0),
            available_seats: (int)($row['available_seats'] ?? 0),
            remarks: isset($row['remarks']) ? (string)$row['remarks'] : null,
            created_at: isset($row['created_at']) ? (string)$row['created_at'] : null,
        );
    }
}
