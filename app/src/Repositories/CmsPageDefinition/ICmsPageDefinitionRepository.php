<?php

namespace App\Repositories\CmsPageDefinition;

use App\Models\Cms\CmsPageDefinition;

interface ICmsPageDefinitionRepository
{
    /**
     * @return CmsPageDefinition[]
     */
    public function findActive(): array;

    public function findById(int $id): ?CmsPageDefinition;
}
