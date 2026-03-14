<?php

namespace App\Repositories\Image;

use App\Framework\BaseRepository;
use App\Repositories\Image\IImageRepository;
use App\Models\Image;

class ImageRepository extends BaseRepository implements IImageRepository
{
    /**
     * All images of given types for one event — ONE query.
     * @return Image[]
     */
    public function findByEventAndTypes(int $eventId, array $types): array
    {
        if (empty($types)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($types), '?'));

        $rows = $this->fetchAll("
            SELECT id, event_id, file_name, image_type, alt_text
            FROM images
            WHERE event_id   = ?
              AND image_type IN ($placeholders)
            ORDER BY id ASC
        ", [$eventId, ...$types]);

        return array_map(fn($row) => Image::fromRow($row), $rows);
    }

    /**
     * First image of a given type for one event.
     */
    public function findOneByEventAndType(int $eventId, string $type): ?Image
    {
        $row = $this->fetchOne('
            SELECT id, event_id, file_name, image_type, alt_text
            FROM images
            WHERE event_id   = ?
              AND image_type = ?
            LIMIT 1
        ', [$eventId, $type]);

        return $row ? Image::fromRow($row) : null;
    }

    /**
     * Images for multiple events grouped by event_id — ONE query.
     * Used for card lists (restaurant cards, story cards, lineup cards, etc.)
     *
     * @param  int[]           $eventIds
     * @param  string[]        $types
     * @return array<int, Image[]>
     */
    public function findByEventIdsAndTypes(array $eventIds, array $types): array
    {
        if (empty($eventIds) || empty($types)) {
            return [];
        }

        $ePlaceholders = implode(',', array_fill(0, count($eventIds), '?'));
        $tPlaceholders = implode(',', array_fill(0, count($types),    '?'));

        $rows = $this->fetchAll("
            SELECT id, event_id, file_name, image_type, alt_text
            FROM images
            WHERE event_id   IN ($ePlaceholders)
              AND image_type IN ($tPlaceholders)
            ORDER BY event_id ASC, id ASC
        ", [...$eventIds, ...$types]);

        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int) $row['event_id']][] = Image::fromRow($row);
        }

        return $grouped;
    }

    public function create(array $data): int
    {
        $this->exec('
            INSERT INTO images (event_id, file_name, image_type, alt_text)
            VALUES (?, ?, ?, ?)
        ', [
            $data['event_id']  ?? null,
            $data['file_name'],
            $data['image_type'],
            $data['alt_text']  ?? null,
        ]);

        return (int) $this->lastInsertId();
    }

    public function delete(int $id): void
    {
        $this->exec('DELETE FROM images WHERE id = ?', [$id]);
    }

    public function deleteByEventId(int $eventId): void
    {
        $this->exec('DELETE FROM images WHERE event_id = ?', [$eventId]);
    }
}
