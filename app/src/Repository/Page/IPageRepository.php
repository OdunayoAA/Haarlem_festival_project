<?php

//namespace App\Repository\Page;

/*
interface IPageRepository
{
    public function findBySlug(string $slug): ?\App\Models\Page;
    public function findSectionsByPageId(int $pageId): array;
}
    */

namespace App\Repository\Page;

use App\Models\Page;
use App\Models\PageSection;

interface IPageRepository
{
    public function findBySlug(string $slug): ?Page;

    /** @return PageSection[] */
    public function findSectionsByPageId(int $pageId): array;

    /** @return array<int, array<string, mixed>> */
    public function getAllPages(): array;

    public function findPageRowById(int $id): ?array;

    public function createPage(array $data): int;

    public function updatePage(int $id, array $data): void;

    public function deletePage(int $id): void;

    public function findSectionById(int $id): ?PageSection;

    public function createSection(array $data): int;

    public function updateSection(int $id, array $data): void;

    public function deleteSection(int $id): void;

    //test
    public function getAllEventTypes(): array;
    public function getAllEvents(): array;
}