<?php

namespace App\Repositories\Page;

use App\Models\Database\Content\Page;

interface IPageRepository
{
    // Loads the shared page by its public slug.
    public function findPageBySlug(string $slug): ?Page;

    // Loads one Dance artist detail page by its public slug.
    public function findDanceArtistDetailBySlug(string $slug): ?Page;

    // Loads one page by its database id.
    public function findPageById(int $id): ?Page;

    // Loads one standalone CMS page by its fixed page-definition code.
    public function findStandaloneByDefinitionCode(string $code): ?Page;

    // Loads the detail page that is linked to one event.
    public function findPageByEventId(int $eventId): ?Page;

    // Loads the event-detail page-definition id for one event type.
    public function findEventDetailPageDefinitionId(int $eventTypeId): ?int;

    // Loads one page-definition id by its unique CMS code.
    public function findPageDefinitionIdByCode(string $code): ?int;

    // Loads one page-definition code by its database id.
    public function findPageDefinitionCodeById(int $pageDefinitionId): ?string;

    // Loads the first real page that uses the selected definition as the editable template source.
    public function findTemplatePageByDefinitionId(int $pageDefinitionId): ?Page;

    /**
     * @return Page[]
     */
    // Loads every CMS page for the admin overview.
    public function findAllPages(): array;

    // Creates one shared CMS page row.
    public function createPage(Page $page): int;

    // Updates one shared CMS page row.
    public function updatePage(Page $page): bool;

    // Deletes one shared CMS page row.
    public function deletePageById(int $id): bool;
}

