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
}