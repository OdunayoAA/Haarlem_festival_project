<?php

namespace App\Services;

use App\Dto\Homepage\HomepageData;
use App\Models\Page;
use App\Models\PageSection;

interface IHomepageService
{
    // Load homepage page metadata.
    public function getPage(): Page;

    /** @return PageSection[] */
    // Load homepage section rows.
    public function getSections(): array;

    // Persist homepage content from the typed payload.
    public function update(HomepageData $data): void;
}
