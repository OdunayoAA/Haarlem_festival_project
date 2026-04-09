<?php

namespace App\Repositories\PageSection;

use App\Models\Database\Content\PageSection;

interface IPageSectionRepository
{
    /**
     * @return PageSection[]
     */
    public function findByPageId(int $pageId): array;

    /**
     * @param string[] $types
     * @return PageSection[]
     */
    public function findByPageIdAndTypes(int $pageId, array $types): array;

    /**
     * @param int[] $pageIds
     * @return array<int, PageSection[]>
     */
    public function findByPageIdsGrouped(array $pageIds): array;

    /**
     * @return string[]
     */
    public function findDefaultSectionTypesForEventTypeId(int $eventTypeId): array;

    /**
     * @return string[]
     */
    public function findSectionTypesForPageDefinitionId(int $pageDefinitionId): array;

    /**
     * @return string[]
     */
    public function findSectionTypesForContext(?int $eventTypeId, bool $isDetailPage, bool $isFixedPage = false, ?string $slug = null): array;

    public function findById(int $id): ?PageSection;

    public function create(PageSection $section): int;

    public function update(PageSection $section): bool;

    public function upsert(PageSection $section): int;

    public function delete(int $id): bool;

    public function deleteByPageId(int $pageId): bool;
}
