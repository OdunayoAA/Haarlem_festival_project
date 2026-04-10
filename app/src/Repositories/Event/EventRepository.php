<?php

namespace App\Repositories\Event;

use App\Framework\BaseRepository;
use App\Models\Database\Event\Event;
use App\Models\Public\Yummy\YummyHero;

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
        e.created_at,
        e.promo_video_url,
        e.promo_video_thumbnail,
        et.name AS event_type_name
    ';

    // Maps one event row into the typed event model. //
    private function hydrateEventFromRow(array $row): Event
    {
        return Event::fromRow($row);
    }

    // Loads one event by id. //
    public function findEventById(int $id): ?Event
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events e
             JOIN event_types et ON et.id = e.event_type_id
             WHERE e.id = ?
             LIMIT 1',
            [$id]
        );

        return $row ? $this->hydrateEventFromRow($row) : null;
    }

    // Loads one event by public slug. //
    public function findEventBySlug(string $slug): ?Event
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events e
             JOIN event_types et ON et.id = e.event_type_id
             WHERE e.slug = ?
             LIMIT 1',
            [$slug]
        );

        return $row ? $this->hydrateEventFromRow($row) : null;
    }

    /** @return Event[] */
    // Loads every event for one event type name. //
    public function findEventsByTypeSlug(string $eventType): array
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
            fn(array $row): Event => $this->hydrateEventFromRow($row),
            $rows
        );
    }

    /**
     * @param int[] $ids
     * @return array<int, Event>
     */
    // Loads several events by id for the shared page layer. //
    public function findEventsByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($ids);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events e
             JOIN event_types et ON et.id = e.event_type_id
             WHERE e.id IN (' . $placeholders . ')',
            $ids
        );

        $events = [];

        foreach ($rows as $row) {
            $event = $this->hydrateEventFromRow($row);
            if ($event->id !== null) {
                $events[$event->id] = $event;
            }
        }

        return $events;
    }

    /** @return Event[] */
    // Loads every event for the shared admin and frontend flows. //
    public function findAllEvents(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events e
             JOIN event_types et ON et.id = e.event_type_id
             ORDER BY et.name ASC, e.title ASC'
        );

        return array_map(
            fn(array $row): Event => $this->hydrateEventFromRow($row),
            $rows
        );
    }

    // Creates one shared event row. //
    public function createEvent(Event $event): int
    {
        $this->exec(
            'INSERT INTO events (
                event_type_id,
                title,
                slug,
                description,
                hero_image,
                created_by,
                promo_video_url,
                promo_video_thumbnail
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $event->event_type_id,
                $event->title,
                $event->slug,
                $event->description,
                $event->hero_image,
                $event->created_by,
                $event->promo_video_url,
                $event->promo_video_thumbnail,
            ]
        );

        return $this->insertId();
    }

    // Updates one shared event row. //
    public function updateEvent(Event $event): bool
    {
        return $this->exec(
            'UPDATE events
             SET event_type_id = ?, title = ?, slug = ?, description = ?, hero_image = ?, promo_video_url = ?, promo_video_thumbnail = ?
             WHERE id = ?',
            [
                $event->event_type_id,
                $event->title,
                $event->slug,
                $event->description,
                $event->hero_image,
                $event->promo_video_url,
                $event->promo_video_thumbnail,
                $event->id,
            ]
        );
    }

    // Deletes one shared event row. //
    public function deleteEventById(int $id): bool
    {
        return $this->exec(
            'DELETE FROM events WHERE id = ?',
            [$id]
        );
    }

    // Loads the yummy hero aggregate for one event. //
    public function findYummyHeroByEventId(int $eventId): ?YummyHero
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

