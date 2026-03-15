<?php

namespace App\Repositories\Event;

use App\Framework\BaseRepository;
use App\Models\Event;
use App\Models\Yummy\YummyHero;

class EventRepository extends BaseRepository implements IEventRepository
{
    private const SELECT_FIELDS = '
        e.id,
        e.event_type_id,
        e.title,
        e.slug,
        e.description,
        e.hero_image,
        e.created_by,
        e.created_at
    ';

    private function mapRowToEvent(array $row): Event
    {
        return Event::fromRow($row);
    }

    public function findById(int $id): ?Event
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events e
             WHERE e.id = ?
             LIMIT 1',
            [$id]
        );

        return $row ? $this->mapRowToEvent($row) : null;
    }

    public function findBySlug(string $slug): ?Event
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events e
             WHERE e.slug = ?
             LIMIT 1',
            [$slug]
        );

        return $row ? $this->mapRowToEvent($row) : null;
    }

    /**
     * @return Event[]
     */
    public function findByType(string $eventType): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events e
             JOIN event_types et ON et.id = e.event_type_id
             WHERE et.name = ?
             ORDER BY e.id ASC',
            [$eventType]
        );

        return array_map(
            fn(array $row): Event => $this->mapRowToEvent($row),
            $rows
        );
    }

    /**
     * @param int[] $ids
     * @return array<int, Event>
     */
    public function findByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($ids);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events e
             WHERE e.id IN (' . $placeholders . ')',
            $ids
        );

        $events = [];

        foreach ($rows as $row) {
            $event = $this->mapRowToEvent($row);
            if ($event->id !== null) {
                $events[$event->id] = $event;
            }
        }

        return $events;
    }

    /**
     * @return Event[]
     */
    public function findAll(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events e
             JOIN event_types et ON et.id = e.event_type_id
             ORDER BY et.name ASC, e.title ASC'
        );

        return array_map(
            fn(array $row): Event => $this->mapRowToEvent($row),
            $rows
        );
    }

    public function create(Event $event): int
    {
        $this->exec(
            'INSERT INTO events (
                event_type_id,
                title,
                slug,
                description,
                hero_image,
                created_by
             ) VALUES (?, ?, ?, ?, ?, ?)',
            [
                $event->event_type_id,
                $event->title,
                $event->slug,
                $event->description,
                $event->hero_image,
                $event->created_by,
            ]
        );

        return $this->insertId();
    }

    public function update(Event $event): bool
    {
        return $this->exec(
            'UPDATE events
             SET event_type_id = ?, title = ?, slug = ?, description = ?, hero_image = ?
             WHERE id = ?',
            [
                $event->event_type_id,
                $event->title,
                $event->slug,
                $event->description,
                $event->hero_image,
                $event->id,
            ]
        );
    }

    public function delete(int $id): bool
    {
        return $this->exec(
            'DELETE FROM events WHERE id = ?',
            [$id]
        );
    }

    public function getHero(int $eventId): ?YummyHero
    {
        $row = $this->fetch(
            "SELECT
                e.title,
                MAX(CASE WHEN i.image_type = 'hero_section_bg' THEN i.file_name END) AS hero_image,
                l.address,
                l.city,
                COUNT(DISTINCT s.id) AS session_count,
                GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS cuisines
             FROM events e
             JOIN sessions s             ON s.event_id  = e.id
             JOIN locations l            ON l.id        = s.location_id
             LEFT JOIN yummy_cuisines yc ON yc.event_id = e.id
             LEFT JOIN cuisines c        ON c.id        = yc.cuisine_id
             LEFT JOIN images i          ON i.event_id  = e.id
             WHERE e.id = ?
             GROUP BY e.id, e.title, l.address, l.city",
            [$eventId]
        );

        return $row ? YummyHero::fromRow($row) : null;
    }
}
