<?php

namespace App\Models\Cms;

use App\Models\EventType;

final class CmsEventTypeTemplate
{
    /**
     * @param string[] $defaultSectionTypes
     */
    public function __construct(
        public readonly EventType $eventType,
        public readonly array $defaultSectionTypes,
    ) {}
}
