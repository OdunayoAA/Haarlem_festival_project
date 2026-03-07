<?php

namespace App\Repository\Page;


interface IPageRepository
{
    public function findBySlug(string $slug): ?\App\Models\Page;
    public function findSectionsByPageId(int $pageId): array;
}
