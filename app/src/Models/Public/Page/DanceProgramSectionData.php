<?php

namespace App\Models\Public\Page;

final class DanceProgramSectionData
{
    /**
     * @param DanceProgramCard[] $cards
     */
    public function __construct(public readonly array $cards) {}
}
