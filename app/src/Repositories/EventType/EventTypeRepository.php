<?php

namespace App\Repositories\EventType;

use App\Framework\BaseRepository;
use App\Models\EventType;

final class EventTypeRepository extends BaseRepository implements IEventTypeRepository
{
    private function mapRowToEventType(array $row): EventType
    {
        return EventType::fromRow($row);
    }

    /**
     * @return EventType[]
     */
    public function findAll(): array
    {
        $rows = $this->fetchAll(
            'SELECT id, name, color, icon, slug
             FROM event_types
             ORDER BY name ASC'
        );

        return array_map(
            fn(array $row): EventType => $this->mapRowToEventType($row),
            $rows
        );
    }

    public function findById(int $id): ?EventType
    {
        $row = $this->fetch(
            'SELECT id, name, color, icon, slug
             FROM event_types
             WHERE id = ?
             LIMIT 1',
            [$id]
        );

        return $row !== null ? $this->mapRowToEventType($row) : null;
    }
}