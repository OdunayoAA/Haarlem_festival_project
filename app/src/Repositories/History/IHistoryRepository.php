<?php

namespace App\Repositories\History;

interface IHistoryRepository
{
    public function getTourLocations(): array;
    public function getTicketTypes(): array;
    public function getTourSessions(): array;
    public function getAvailableSpots(string $date, string $time, string $language): int;
    public function getLocationByEventId(int $eventId): ?array;
    public function getDetailSections(int $pageId): array;
}