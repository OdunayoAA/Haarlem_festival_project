<?php

namespace App\Services\Cms\Page;

use App\Models\PageSection;

interface ICmsDetailPageDefaults
{
    /**
     * @return PageSection[]
     */
    // Builds the default section set for one supported detail-page definition. //
    public function build(string $pageDefinitionCode, int $pageId = 0): array;

    // Checks whether the selected page definition owns code-based detail defaults. //
    public function supports(string $pageDefinitionCode): bool;
}
