<?php

namespace App\Repositories\Image;

use App\Framework\BaseRepository;
use App\Models\Image;

class ImageRepository extends BaseRepository implements IImageRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    /** @return Image[] */
    public function findByEventAndTypes(int $eventId, array $types): array
    {
        if (empty($types)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($types), '?'));

        $rows = $this->fetchAll("
            SELECT id, file_name, image_type
            FROM images
            WHERE event_id = ?
            AND image_type IN ($placeholders)
            ORDER BY id ASC
        ", [$eventId, ...$types]);

        return array_map(fn($row) => Image::fromRow($row), $rows);
    }
    /**
 * @param  int[]    $eventIds
 * @param  string[] $types
 * @return array<int, Image[]>  keyed by event_id
 */
public function findByEventIdsAndType(array $eventIds, array $types): array
{
    if (empty($eventIds) || empty($types)) {
        return [];
    }

    $eventPlaceholders = implode(',', array_fill(0, count($eventIds), '?'));
    $typePlaceholders  = implode(',', array_fill(0, count($types),    '?'));

    $rows = $this->fetchAll("
        SELECT id, event_id, file_name, image_type, alt_text, sort_order
        FROM images
        WHERE event_id   IN ($eventPlaceholders)
          AND image_type IN ($typePlaceholders)
        ORDER BY sort_order ASC, id ASC
    ", [...$eventIds, ...$types]);

    $grouped = [];

    foreach ($rows as $row) {
        $grouped[(int)$row['event_id']][] = Image::fromRow($row);
    }

    return $grouped;
}
}
