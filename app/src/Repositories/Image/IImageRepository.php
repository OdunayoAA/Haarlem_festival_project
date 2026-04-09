<?php

namespace App\Repositories\Image;

use App\Models\Database\Content\Image;

interface IImageRepository
{
    /**
     * @param string[] $types
     * @return Image[]
     */
    public function findByEventAndTypes(int $eventId, array $types): array;

    public function findOneByEventAndType(int $eventId, string $type): ?Image;

    /**
     * @param int[] $eventIds
     * @param string[] $types
     * @return array<int, Image[]>
     */
    public function findByEventIdsAndTypes(array $eventIds, array $types): array;

    public function create(Image $image): int;

    public function delete(int $id): bool;

    public function deleteByEventId(int $eventId): bool;
}