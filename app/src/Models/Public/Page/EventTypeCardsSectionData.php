<?php

namespace App\Models\Public\Page;

final class EventTypeCardsSectionData
{
    /**
     * @param EventTypeCard[] $events
     */
    public function __construct(public readonly array $events) {}
}
