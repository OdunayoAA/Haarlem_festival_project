<?php

namespace App\Models\Database\Event;

final class SessionWithLocationAndHall
{
    public function __construct(
        public readonly int $id,
        public readonly int $eventId,
        public readonly string $sessionDate,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly ?string $language,
        public readonly int $totalSeats,
        public readonly int $availableSeats,
        public readonly ?string $remarks,
        public readonly string $locationName,
        public readonly string $locationAddress,
        public readonly string $locationCity,
        public readonly ?string $hallName,
        public readonly ?int $hallCapacity,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            eventId: (int) $row['event_id'],
            sessionDate: (string) $row['session_date'],
            startTime: (string) $row['start_time'],
            endTime: (string) $row['end_time'],
            language: $row['language'] ?? null,
            totalSeats: (int) $row['total_seats'],
            availableSeats: (int) $row['available_seats'],
            remarks: $row['remarks'] ?? null,
            locationName: (string) $row['location_name'],
            locationAddress: (string) $row['location_address'],
            locationCity: (string) $row['location_city'],
            hallName: isset($row['hall_name']) ? (string) $row['hall_name'] : null,
            hallCapacity: isset($row['hall_capacity']) ? (int) $row['hall_capacity'] : null,
        );
    }
}