<?php

namespace App\Repositories\CmsPageDefinition;

use App\Framework\BaseRepository;
use App\Models\Cms\CmsPageDefinition;

final class CmsPageDefinitionRepository extends BaseRepository implements ICmsPageDefinitionRepository
{
    // Maps one CMS page definition row into the typed definition model.
    private function mapRowToDefinition(array $row): CmsPageDefinition
    {
        return CmsPageDefinition::fromRow($row);
    }

    /**
     * @return CmsPageDefinition[]
     */
    // Loads every active CMS page definition for the page create and edit flow.
    public function findActive(): array
    {
        $rows = $this->fetchAll(
            'SELECT id, code, title, slug, page_type, event_type_id, is_active
             FROM cms_page_definitions
             WHERE is_active = 1
             ORDER BY page_type ASC, title ASC'
        );

        return array_map(
            fn(array $row): CmsPageDefinition => $this->mapRowToDefinition($row),
            $rows
        );
    }

    // Loads one CMS page definition by id for the admin page form.
    public function findById(int $id): ?CmsPageDefinition
    {
        $row = $this->fetch(
            'SELECT id, code, title, slug, page_type, event_type_id, is_active
             FROM cms_page_definitions
             WHERE id = ?
             LIMIT 1',
            [$id]
        );

        return $row !== null ? $this->mapRowToDefinition($row) : null;
    }
}
