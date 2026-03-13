<?php

namespace App\Repositories\Event;

use App\Enums\EventType;
use App\Framework\BaseRepository;
use App\Models\Event;

class EventRepository extends BaseRepository implements IEventRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    /** @return Event[] */
    public function findByType(EventType $type): array
    {
        $rows = $this->fetchAll("
            SELECT
                e.id,
                e.event_type_id,
                e.title,
                e.slug,
                e.description,
                e.hero_image,
                e.created_by,
                e.created_at,
                e.promo_video_url,
                e.promo_video_thumbnail,
                et.name AS event_type_name
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            WHERE et.name = ?
            ORDER BY e.title ASC
        ", [$type->value]);

        return array_map(fn($row) => Event::fromRow($row), $rows);
    }
    public function findById(int $id): ?Event
{
    $row = $this->fetchOne("
        SELECT
            e.id,
            e.event_type_id,
            e.title,
            e.slug,
            e.description,
            e.hero_image,
            e.created_by,
            e.created_at,
            e.promo_video_url,
            e.promo_video_thumbnail,
            et.name AS event_type_name
        FROM events e
        JOIN event_types et ON et.id = e.event_type_id
        WHERE e.id = ?
        LIMIT 1
    ", [$id]);

    return $row ? Event::fromRow($row) : null;
}

    /**
     * @param int[] $eventIds
     * @return array<int, array<int,string>> map event_id => cuisine names
     */
    public function findCuisinesByEventIds(array $eventIds): array
    {
        if (empty($eventIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));

        $rows = $this->fetchAll("
            SELECT yc.event_id, c.name
            FROM yummy_cuisines yc
            JOIN cuisines c ON c.id = yc.cuisine_id
            WHERE yc.event_id IN ($placeholders)
            ORDER BY c.name ASC
        ", $eventIds);

        $map = [];
        foreach ($rows as $row) {
            $eid = (int)$row['event_id'];
            $map[$eid][] = (string)$row['name'];
        }

        return $map;
    }
}
