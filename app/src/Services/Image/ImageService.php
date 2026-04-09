<?php

namespace App\Services\Image;

use App\Models\Database\Content\Image;
use App\Repositories\Image\IImageRepository;
use App\Repositories\Image\ImageRepository;

class ImageService implements IImageService
{
    private function repo(): IImageRepository
    {
        return new ImageRepository();
    }

    /**
     * @param string[] $types
     * @return Image[]
     */
    public function findByEventAndTypes(int $eventId, array $types): array
    {
        return $this->repo()->findByEventAndTypes($eventId, $types);
    }

    public function findOneByEventAndType(int $eventId, string $type): ?Image
    {
        return $this->repo()->findImageByEventAndType($eventId, $type);
    }

    /**
     * @param int[] $eventIds
     * @param string[] $types
     * @return array<int, Image[]>
     */
    public function findByEventIdsAndTypes(array $eventIds, array $types): array
    {
        return $this->repo()->findByEventIdsAndTypes($eventIds, $types);
    }

    public function create(Image $image): int
    {
        return $this->repo()->createImage($image);
    }

    public function delete(int $id): bool
    {
        return $this->repo()->deleteImageById($id);
    }

    public function deleteByEventId(int $eventId): bool
    {
        return $this->repo()->deleteByEventId($eventId);
    }
}
