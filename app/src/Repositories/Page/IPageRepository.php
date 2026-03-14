<?php

namespace App\Repositories\Page;

use App\Models\Page;

interface IPageRepository
{
    public function findBySlug(string $slug): ?Page;

    public function findById(int $id): ?Page;

    /**
     * @return Page[]
     */
    public function findAll(): array;

    public function create(Page $page): int;

    public function update(Page $page): bool;

    public function delete(int $id): bool;
}