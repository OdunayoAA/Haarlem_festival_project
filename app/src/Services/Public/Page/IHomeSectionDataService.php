<?php

namespace App\Services\Public\Page;

use App\Enum\SectionType;

interface IHomeSectionDataService
{
    public function build(SectionType $type): ?object;
}
