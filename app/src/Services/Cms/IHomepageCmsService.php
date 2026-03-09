<?php

namespace App\Services\Cms;

use App\Dto\Homepage\HomepageData;

interface IHomepageCmsService
{
    // Persist homepage content from the typed payload.
    public function update(HomepageData $data): void;
}
