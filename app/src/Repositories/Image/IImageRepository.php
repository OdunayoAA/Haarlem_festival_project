<?php

namespace App\Repositories\Image;

use App\Models\Image;

interface IImageRepository
{
    public function findByEventAndTypes(int $eventId, array $types): array;
    public function findOneByEventAndType(int $eventId, string $type): ?Image;
    public function findByEventIdsAndTypes(array $eventIds, array $types): array;
    public function create(array $data): int;
    public function delete(int $id): void;
    public function deleteByEventId(int $eventId): void;
}
