<?php

namespace App\Repositories\Event;

use App\Framework\BaseRepository;
use App\Models\Database\Event\Event;
use App\Models\Public\Yummy\YummyHero;

class EventRepository extends BaseRepository implements IEventRepository
{
    private const SELECT_FIELDS = '
        event_record.id,
        event_record.event_type_id,
        event_record.title,
        event_record.slug,
        event_record.description,
        event_record.hero_image,
        event_record.created_by,
        event_record.created_at,
        event_record.promo_video_url,
        event_record.promo_video_thumbnail,
        event_type.name AS event_type_name
    ';

    // Maps one event row into the typed event model. //
    private function hydrateEventFromRow(array $eventRow): Event
    {
        return Event::fromRow($eventRow);
    }

    // Loads one event by id. //
    public function findEventById(int $eventId): ?Event
    {
        $eventRow = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events event_record
             JOIN event_types event_type ON event_type.id = event_record.event_type_id
             WHERE event_record.id = ?
             LIMIT 1',
            [$eventId]
        );

        return $eventRow ? $this->hydrateEventFromRow($eventRow) : null;
    }

    // Loads one event by public slug. //
    public function findEventBySlug(string $slug): ?Event
    {
        $eventRow = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events event_record
             JOIN event_types event_type ON event_type.id = event_record.event_type_id
             WHERE event_record.slug = ?
             LIMIT 1',
            [$slug]
        );

        return $eventRow ? $this->hydrateEventFromRow($eventRow) : null;
    }

    /** @return Event[] */
    // Loads every event for one event type name. //
    public function findEventsByTypeSlug(string $eventType): array
    {
        $eventRows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events event_record
             JOIN event_types event_type ON event_type.id = event_record.event_type_id
             WHERE event_type.name = ?
             ORDER BY event_record.id ASC',
            [$eventType]
        );

        return array_map(
            fn(array $eventRow): Event => $this->hydrateEventFromRow($eventRow),
            $eventRows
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

        $eventRows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events event_record
             JOIN event_types event_type ON event_type.id = event_record.event_type_id
             WHERE event_record.id IN (' . $placeholders . ')',
            $ids
        );

        $events = [];

        foreach ($eventRows as $eventRow) {
            $event = $this->hydrateEventFromRow($eventRow);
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
        $eventRows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM events event_record
             JOIN event_types event_type ON event_type.id = event_record.event_type_id
             ORDER BY event_type.name ASC, event_record.title ASC'
        );

        return array_map(
            fn(array $eventRow): Event => $this->hydrateEventFromRow($eventRow),
            $eventRows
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
    public function deleteEventById(int $eventId): bool
    {
        return $this->exec(
            'DELETE FROM events WHERE id = ?',
            [$eventId]
        );
    }

    // Loads the yummy hero aggregate for one event. //
    public function findYummyHeroByEventId(int $eventId): ?YummyHero
    {
        $yummyHeroRow = $this->fetch(
            "SELECT
                event_record.title,
                MAX(CASE WHEN i.image_type = 'hero_section_bg' THEN i.file_name END) AS hero_image,
                l.address,
                l.city,
                COUNT(DISTINCT s.id) AS session_count,
                GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS cuisines
             FROM events event_record
             JOIN sessions s             ON s.event_id  = event_record.id
             JOIN locations l            ON l.id        = s.location_id
             LEFT JOIN yummy_cuisines yc ON yc.event_id = event_record.id
             LEFT JOIN cuisines c        ON c.id        = yc.cuisine_id
             LEFT JOIN images i          ON i.event_id  = event_record.id
             WHERE event_record.id = ?
             GROUP BY event_record.id, event_record.title, l.address, l.city",
            [$eventId]
        );

        return $yummyHeroRow ? YummyHero::fromRow($yummyHeroRow) : null;
    }
}

