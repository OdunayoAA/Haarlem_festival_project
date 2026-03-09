<?php

namespace App\Services\Cms;

use App\Dto\Homepage\HomepageData;

interface IHomepageCmsService
{
    public function update(HomepageData $data): void;
}
