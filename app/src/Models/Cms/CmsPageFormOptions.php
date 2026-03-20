<?php

namespace App\Models\Cms;

use App\Models\Event;

final class CmsPageFormOptions
{
    /**
     * @param CmsPageDefinition[] $pageDefinitions
     * @param Event[] $events
     */
    public function __construct(
        public readonly array $pageDefinitions,
        public readonly array $events,
    ) {}
}
