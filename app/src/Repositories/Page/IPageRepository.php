<?php

namespace App\Repositories\Page;

use App\Models\Page;

interface IPageRepository
{
    public function findBySlug(string $slug): ?Page;
    public function findById(int $id): ?Page;
    public function findAll(): array;
    public function createPage(array $data): int;
    public function updatePage(int $id, array $data): void;
    public function deletePage(int $id): void;
}
