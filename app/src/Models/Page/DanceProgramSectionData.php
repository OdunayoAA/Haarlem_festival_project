<?php

namespace App\Models\Page;

final class DanceProgramSectionData
{
    /**
     * @param DanceProgramCard[] $cards
     */
    public function __construct(public readonly array $cards) {}
}
