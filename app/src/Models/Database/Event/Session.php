<?php

namespace App\Models\Database\Event;

class Session
{
    public function __construct(
        public readonly int     $id,
        public readonly int     $eventId,
        public readonly int     $locationId,
        public readonly ?int    $hallId,
        public readonly ?int    $chefId,
        public readonly string  $sessionDate,
        public readonly string  $startTime,
        public readonly string  $endTime,
        public readonly ?string $language,
        public readonly int     $totalSeats,
        public readonly int     $availableSeats,
        public readonly ?string $remarks,
        public readonly ?string $createdAt,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id:             (int)$row['id'],
            eventId:        (int)$row['event_id'],
            locationId:     (int)$row['location_id'],
            hallId:         isset($row['hall_id'])  ? (int)$row['hall_id']  : null,
            chefId:         isset($row['chef_id'])  ? (int)$row['chef_id']  : null,
            sessionDate:    (string)$row['session_date'],
            startTime:      (string)$row['start_time'],
            endTime:        (string)$row['end_time'],
            language:       $row['language']    ?? null,
            totalSeats:     (int)$row['total_seats'],
            availableSeats: (int)$row['available_seats'],
            remarks:        $row['remarks']     ?? null,
            createdAt:      $row['created_at']  ?? null,
        );
    }
}