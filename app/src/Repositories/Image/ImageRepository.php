<?php

namespace App\Repositories\Image;

use App\Framework\BaseRepository;
use App\Models\Database\Content\Image;

class ImageRepository extends BaseRepository implements IImageRepository
{
    private const SELECT_FIELDS = '
        id,
        event_id,
        file_name,
        image_type,
        alt_text,
        sort_order
    ';

    private function hydrateImageFromRow(array $row): Image
    {
        return Image::fromRow($row);
    }

    /**
     * @param string[] $types
     * @return Image[]
     */
    public function findByEventAndTypes(int $eventId, array $types): array
    {
        if ($types === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($types);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM images
             WHERE event_id = ?
               AND image_type IN (' . $placeholders . ')
             ORDER BY sort_order ASC, id ASC',
            [$eventId, ...$types]
        );

        return array_map(
            fn(array $row): Image => $this->hydrateImageFromRow($row),
            $rows
        );
    }

    public function findImageByEventAndType(int $eventId, string $type): ?Image
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM images
             WHERE event_id = ?
               AND image_type = ?
             ORDER BY sort_order ASC, id ASC
             LIMIT 1',
            [$eventId, $type]
        );

        return $row ? $this->hydrateImageFromRow($row) : null;
    }

    /**
     * @param int[] $eventIds
     * @param string[] $types
     * @return array<int, Image[]>
     */
    public function findByEventIdsAndTypes(array $eventIds, array $types): array
    {
        if ($eventIds === [] || $types === []) {
            return [];
        }

        $eventPlaceholders = $this->buildPlaceholders($eventIds);
        $typePlaceholders = $this->buildPlaceholders($types);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM images
             WHERE event_id IN (' . $eventPlaceholders . ')
               AND image_type IN (' . $typePlaceholders . ')
             ORDER BY event_id ASC, sort_order ASC, id ASC',
            [...$eventIds, ...$types]
        );

        $imagesByEventId = [];

        foreach ($rows as $row) {
            $image = $this->hydrateImageFromRow($row);
            if ($image->eventId === null) {
                continue;
            }

            $imagesByEventId[$image->eventId][] = $image;
        }

        return $imagesByEventId;
    }

    public function createImage(Image $image): int
    {
        $this->exec(
            'INSERT INTO images (event_id, file_name, image_type, alt_text, sort_order)
             VALUES (?, ?, ?, ?, ?)',
            [
                $image->eventId,
                $image->fileName,
                $image->imageType,
                $image->altText,
                $image->sortOrder,
            ]
        );

        return $this->insertId();
    }

    public function deleteImageById(int $imageId): bool
    {
        return $this->exec(
            'DELETE FROM images WHERE id = ?',
            [$imageId]
        );
    }

    public function deleteByEventId(int $eventId): bool
    {
        return $this->exec(
            'DELETE FROM images WHERE event_id = ?',
            [$eventId]
        );
    }
}
