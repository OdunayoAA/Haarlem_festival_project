<?php

namespace App\Repositories\PageSection;

use App\Models\Database\Content\PageSection;

interface IPageSectionRepository
{
    /**
     * @return PageSection[]
     */
    public function findPageSectionsByPageId(int $pageId): array;

    /**
     * @param string[] $types
     * @return PageSection[]
     */
    public function findPageSectionsByPageIdAndTypes(int $pageId, array $types): array;

    /**
     * @param int[] $pageIds
     * @return array<int, PageSection[]>
     */
    public function findPageSectionsGroupedByPageId(array $pageIds): array;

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
    public function findAllowedSectionTypesForContext(?int $eventTypeId, bool $isDetailPage, bool $isFixedPage = false, ?string $slug = null): array;

    public function findPageSectionById(int $id): ?PageSection;

    public function createPageSection(PageSection $section): int;

    public function updatePageSection(PageSection $section): bool;

    public function savePageSection(PageSection $section): int;

    public function deletePageSectionById(int $id): bool;

    public function deletePageSectionsByPageId(int $pageId): bool;
}

