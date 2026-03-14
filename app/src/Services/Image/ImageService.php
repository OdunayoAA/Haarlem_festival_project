<?php

namespace App\Services\Image;

use App\Models\Image;
use App\Repositories\Image\IImageRepository;
use App\Repositories\Image\ImageRepository;
use App\Services\Image\IImageService;

class ImageService implements IImageService
{
    private function repo(): IImageRepository
    {
        return new ImageRepository();
    }

    /** @return Image[] */
    public function findByEventAndTypes(int $eventId, array $types): array
    {
        return $this->repo()->findByEventAndTypes($eventId, $types);
    }

    public function findOneByEventAndType(int $eventId, string $type): ?Image
    {
        return $this->repo()->findOneByEventAndType($eventId, $type);
    }

    /**
     * @param  int[]              $eventIds
     * @return array<int, Image[]> keyed by event_id
     */
    public function findByEventIdsAndTypes(array $eventIds, array $types): array
    {
        return $this->repo()->findByEventIdsAndTypes($eventIds, $types);
    }

    public function create(array $data): int
    {
        return $this->repo()->create($data);
    }

    public function delete(int $id): void
    {
        $this->repo()->delete($id);
    }

    public function deleteByEventId(int $eventId): void
    {
        $this->repo()->deleteByEventId($eventId);
    }
}
