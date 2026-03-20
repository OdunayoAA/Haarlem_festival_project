<?php

namespace App\Repositories\Page;

use App\Models\Page;

interface IPageRepository
{
    // Loads the shared page by its public slug.
    public function findBySlug(string $slug): ?Page;

    // Loads one page by its database id.
    public function findById(int $id): ?Page;

    // Loads the detail page that is linked to one event.
    public function findByEventId(int $eventId): ?Page;

    // Loads the stored page that is linked to one CMS page definition.
    public function findByPageDefinitionId(int $pageDefinitionId): ?Page;

    // Loads the landing page for one event type.
    public function findLandingPageByEventTypeId(int $eventTypeId): ?Page;

    /**
     * @return Page[]
     */
    // Loads every CMS page for the admin overview.
    public function findAll(): array;

    // Creates one shared CMS page row.
    public function create(Page $page): int;

    // Updates one shared CMS page row.
    public function update(Page $page): bool;

    // Deletes one shared CMS page row.
    public function delete(int $id): bool;
}
