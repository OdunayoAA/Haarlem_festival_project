<?php

namespace App\Repository\Page;


interface IPageRepository
{
    public function findBySlug(string $slug): ?array;
    public function findSectionsByPageId(int $pageId): array;
}
