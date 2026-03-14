<?php

namespace App\Repositories\Event;

use App\Framework\BaseRepository;
use App\Repositories\Event\IEventRepository;
use App\Models\Event;

class EventRepository extends BaseRepository implements IEventRepository
{
    public function findById(int $id): ?Event
    {
        $row = $this->fetchOne('
            SELECT
                e.id,
                e.event_type_id,
                e.title,
                e.slug,
                e.description,
                e.hero_image,
                e.created_by,
                e.created_at,
                et.name AS event_type
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            WHERE e.id = ?
            LIMIT 1
        ', [$id]);

        return $row ? Event::fromRow($row) : null;
    }

    public function findBySlug(string $slug): ?Event
    {
        $row = $this->fetchOne('
            SELECT
                e.id,
                e.event_type_id,
                e.title,
                e.slug,
                e.description,
                e.hero_image,
                e.created_by,
                e.created_at,
                et.name AS event_type
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            WHERE e.slug = ?
            LIMIT 1
        ', [$slug]);

        return $row ? Event::fromRow($row) : null;
    }

    /** @return Event[] */
    public function findByType(string $eventType): array
    {
        $rows = $this->fetchAll('
            SELECT
                e.id,
                e.event_type_id,
                e.title,
                e.slug,
                e.description,
                e.hero_image,
                e.created_by,
                e.created_at,
                et.name AS event_type
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            WHERE et.name = ?
            ORDER BY e.id ASC
        ', [$eventType]);

        return array_map(fn($row) => Event::fromRow($row), $rows);
    }

    /**
     * All Yummy restaurant cards with min price and cuisines — ONE query.
     * Joins sessions + ticket_prices + cuisines so the service needs no extra calls.
     * @return array[]
     */
    public function findYummyCards(): array
    {
        return $this->fetchAll('
            SELECT
                e.id,
                e.title,
                e.slug,
                e.description,
                et.name                                                        AS event_type,
                MIN(tp.price)                                                  AS min_price,
                GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ", ")  AS cuisines
            FROM events e
            JOIN event_types et         ON et.id = e.event_type_id AND et.name = "Yummy"
            LEFT JOIN sessions s        ON s.event_id = e.id
            LEFT JOIN ticket_prices tp  ON tp.session_id = s.id AND tp.ticket_type_id = 1
            LEFT JOIN yummy_cuisines yc ON yc.event_id = e.id
            LEFT JOIN cuisines c        ON c.id = yc.cuisine_id
            GROUP BY e.id, e.title, e.slug, e.description, et.name
            ORDER BY e.id ASC
        ', []);
    }

    /** @return string[] */
    public function findYummyCuisines(): array
    {
        return array_column($this->fetchAll('
            SELECT DISTINCT c.name
            FROM cuisines c
            JOIN yummy_cuisines yc ON yc.cuisine_id = c.id
            ORDER BY c.name ASC
        ', []), 'name');
    }

    /**
     * @param  int[]   $ids
     * @return Event[] keyed by event id
     */
    public function findByIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $rows = $this->fetchAll("
            SELECT
                e.id,
                e.event_type_id,
                e.title,
                e.slug,
                e.description,
                e.hero_image,
                et.name AS event_type
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            WHERE e.id IN ($placeholders)
        ", $ids);

        $result = [];
        foreach ($rows as $row) {
            $result[(int) $row['id']] = Event::fromRow($row);
        }
        return $result;
    }

    /** @return array[] */
    public function findAll(): array
    {
        return $this->fetchAll('
            SELECT
                e.id,
                e.event_type_id,
                e.title,
                e.slug,
                e.description,
                e.hero_image,
                e.created_at,
                et.name AS event_type
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            ORDER BY et.name ASC, e.title ASC
        ', []);
    }

    public function create(array $data): int
    {
        $this->exec('
            INSERT INTO events (
                event_type_id,
                title,
                slug,
                description,
                hero_image,
                created_by
            ) VALUES (?, ?, ?, ?, ?, ?)
        ', [
            $data['event_type_id'],
            $data['title'],
            $data['slug'],
            $data['description'] ?? null,
            $data['hero_image']  ?? null,
            $data['created_by'],
        ]);

        return (int) $this->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->exec('
            UPDATE events SET
                title       = ?,
                slug        = ?,
                description = ?,
                hero_image  = ?
            WHERE id = ?
        ', [
            $data['title'],
            $data['slug'],
            $data['description'] ?? null,
            $data['hero_image']  ?? null,
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $this->exec('DELETE FROM events WHERE id = ?', [$id]);
    }
}
