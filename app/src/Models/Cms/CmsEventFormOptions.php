<?php

namespace App\Models\Cms;

use App\Models\EventType;

final class CmsEventFormOptions
{
    /**
     * @param EventType[] $eventTypes
     * @param CmsEventTypeTemplate[] $templates
     */
    public function __construct(
        public readonly array $eventTypes,
        public readonly array $templates,
    ) {}
}
