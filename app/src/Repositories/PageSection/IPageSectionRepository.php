<?php

namespace App\Repositories\PageSection;

use App\Models\PageSection;

interface IPageSectionRepository
{
    public function findByPageId(int $pageId): array;
    public function findByPageIdAndTypes(int $pageId, array $types): array;
    public function findByPageIds(array $pageIds): array;
    public function findById(int $id): ?PageSection;
    public function create(array $data): int;
    public function update(int $id, array $data): void;
    public function upsert(array $data): int;
    public function delete(int $id): void;
    public function deleteByPageId(int $pageId): void;
}
