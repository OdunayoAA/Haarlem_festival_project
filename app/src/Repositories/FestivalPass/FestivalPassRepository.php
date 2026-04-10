<?php

namespace App\Repositories\FestivalPass;

use App\Framework\BaseRepository;
use App\Models\Database\Commerce\FestivalPass;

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
        sort_order
    ';

    // Maps one database row onto the shared festival-pass model. //
    private function hydrateFestivalPassFromRow(array $festivalPassRow): FestivalPass
    {
        return FestivalPass::fromArray($festivalPassRow);
    }

    /** @return FestivalPass[] */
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
            fn(array $row): FestivalPass => $this->hydrateFestivalPassFromRow($row),
            $rows
        );
    }

    /** @return FestivalPass[] */
    public function findVisibleByEventTypeId(int $eventTypeId): array
    {
        return $this->findByEventTypeId($eventTypeId);
    }

    /**
     * @param int[] $ids
     * @return array<int, FestivalPass>
     */
    // Loads festival passes by id for the shared order and admin detail flows. //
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
            $festivalPass = $this->hydrateFestivalPassFromRow($row);
            $festivalPasses[$festivalPass->id] = $festivalPass;
        }

        return $festivalPasses;
    }

    // Creates one shared festival pass row for the selected event type. //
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
                sort_order,
                is_visible
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)',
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
                $festivalPass->sortOrder,
            ]
        );

        return $this->insertId();
    }

    // Updates one shared festival pass row from the CMS editor. //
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
                 sort_order = ?,
                 is_visible = 1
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
                $festivalPass->sortOrder,
                $festivalPass->id,
            ]
        );
    }

    // Deletes one shared festival pass row for the CMS pass editor. //
    public function delete(int $festivalPassId): bool
    {
        return $this->exec(
            'DELETE FROM festival_passes WHERE id = ?',
            [$festivalPassId]
        );
    }
}

