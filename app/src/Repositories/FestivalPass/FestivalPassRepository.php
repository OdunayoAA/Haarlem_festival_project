<?php

namespace App\Repositories\FestivalPass;

use App\Framework\BaseRepository;
use App\Models\FestivalPass;

class FestivalPassRepository extends BaseRepository implements IFestivalPassRepository
{
    private const SELECT_FIELDS = '
        id,
        event_type_id,
        title,
        subtitle,
        description,
        price,
        badge_text,
        disclaimer,
        image_url,
        button_text,
        button_url,
        sort_order,
        is_visible
    ';

    private function mapRowToFestivalPass(array $row): FestivalPass
    {
        return FestivalPass::fromArray($row);
    }

    /**
     * @return FestivalPass[]
     */
    public function findByEventTypeId(int $eventTypeId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM festival_passes
             WHERE event_type_id = ?
             ORDER BY sort_order ASC, id ASC',
            [$eventTypeId]
        );

        return array_map(
            fn(array $row): FestivalPass => $this->mapRowToFestivalPass($row),
            $rows
        );
    }

    /**
     * @return FestivalPass[]
     */
    public function findVisibleByEventTypeId(int $eventTypeId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM festival_passes
             WHERE event_type_id = ? AND is_visible = 1
             ORDER BY sort_order ASC, id ASC',
            [$eventTypeId]
        );

        return array_map(
            fn(array $row): FestivalPass => $this->mapRowToFestivalPass($row),
            $rows
        );
    }

    /**
     * @param int[] $ids
     * @return array<int, FestivalPass>
     */
    // Loads festival passes by id for the shared order and admin detail flows.
    public function findByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM festival_passes
             WHERE id IN (' . $this->buildPlaceholders($ids) . ')',
            $ids
        );

        $festivalPasses = [];

        foreach ($rows as $row) {
            $festivalPass = $this->mapRowToFestivalPass($row);
            $festivalPasses[$festivalPass->id] = $festivalPass;
        }

        return $festivalPasses;
    }

    // Creates one shared festival pass row for the selected event type.
    public function create(FestivalPass $festivalPass): int
    {
        $this->exec(
            'INSERT INTO festival_passes (
                event_type_id,
                title,
                subtitle,
                description,
                price,
                badge_text,
                disclaimer,
                image_url,
                button_text,
                button_url,
                sort_order,
                is_visible
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $festivalPass->eventTypeId,
                $festivalPass->title,
                $festivalPass->subtitle,
                $festivalPass->description,
                $festivalPass->price,
                $festivalPass->badgeText,
                $festivalPass->disclaimer,
                $festivalPass->imageUrl,
                $festivalPass->buttonText,
                $festivalPass->buttonUrl,
                $festivalPass->sortOrder,
                $festivalPass->isVisible ? 1 : 0,
            ]
        );

        return $this->insertId();
    }

    // Updates one shared festival pass row from the CMS editor.
    public function update(FestivalPass $festivalPass): bool
    {
        return $this->exec(
            'UPDATE festival_passes
             SET event_type_id = ?,
                 title = ?,
                 subtitle = ?,
                 description = ?,
                 price = ?,
                 badge_text = ?,
                 disclaimer = ?,
                 image_url = ?,
                 button_text = ?,
                 button_url = ?,
                 sort_order = ?,
                 is_visible = ?
             WHERE id = ?',
            [
                $festivalPass->eventTypeId,
                $festivalPass->title,
                $festivalPass->subtitle,
                $festivalPass->description,
                $festivalPass->price,
                $festivalPass->badgeText,
                $festivalPass->disclaimer,
                $festivalPass->imageUrl,
                $festivalPass->buttonText,
                $festivalPass->buttonUrl,
                $festivalPass->sortOrder,
                $festivalPass->isVisible ? 1 : 0,
                $festivalPass->id,
            ]
        );
    }

    // Deletes one shared festival pass row for the CMS pass editor.
    public function delete(int $id): bool
    {
        return $this->exec(
            'DELETE FROM festival_passes WHERE id = ?',
            [$id]
        );
    }
}
