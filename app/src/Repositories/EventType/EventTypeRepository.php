<?php

namespace App\Repositories\EventType;

use App\Framework\BaseRepository;
use App\Models\Database\Event\EventType;

final class EventTypeRepository extends BaseRepository implements IEventTypeRepository
{
    // Maps one event type row from the shared table into the typed model.
    private function hydrateEventTypeFromRow(array $row): EventType
    {
        return new EventType(
            id: isset($row['id']) ? (int) $row['id'] : null,
            name: (string) ($row['name'] ?? ''),
        );
    }

    /**
     * @return EventType[]
     */
    public function findAllEventTypes(): array
    {
        $rows = $this->fetchAll(
            'SELECT id, name
             FROM event_types
             ORDER BY name ASC'
        );

        return array_map(
            fn(array $row): EventType => $this->hydrateEventTypeFromRow($row),
            $rows
        );
    }

    // Loads one event type by id for CMS page validation.
    public function findEventTypeById(int $id): ?EventType
    {
        $row = $this->fetch(
            'SELECT id, name
             FROM event_types
             WHERE id = ?
             LIMIT 1',
            [$id]
        );

        return $row !== null ? $this->hydrateEventTypeFromRow($row) : null;
    }
}

