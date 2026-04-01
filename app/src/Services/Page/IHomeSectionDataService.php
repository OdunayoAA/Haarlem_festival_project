<?php

namespace App\Services\Page;

use App\Enum\SectionType;

interface IHomeSectionDataService
{
    public function build(SectionType $type): ?object;
}
