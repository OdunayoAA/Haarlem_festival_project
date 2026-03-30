<?php

namespace App\Models\Page;

final class JazzArtistOverviewSectionData
{
    /**
     * @param JazzArtistOverviewCard[] $events
     */
    public function __construct(public readonly array $events) {}
}
