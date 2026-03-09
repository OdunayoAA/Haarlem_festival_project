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
}
