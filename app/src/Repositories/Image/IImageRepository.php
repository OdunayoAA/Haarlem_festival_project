<?php
// App/Repositories/Image/IImageRepository.php
namespace App\Repositories\Image;

use App\Models\Image;

interface IImageRepository
{

    public function findByEventAndTypes(int $eventId, array $types): array;

    /**
     * Images keyed by event id, filtered by type.
     * @param int[] $eventIds
     * @param string[] $types
     * @return array<int, Image[]> keyed by event_id
     */
    public function findByEventIdsAndType(array $eventIds, array $types): array;

}
