<?php

namespace App\Models\Public\Page;

final class HistoryLocationsSectionData
{
    /**
     * @param HistoryLocationCard[] $locations
     */
    public function __construct(public readonly array $locations) {}
}
