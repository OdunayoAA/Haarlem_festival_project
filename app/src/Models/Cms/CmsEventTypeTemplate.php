<?php

namespace App\Models\Cms;

use App\Models\EventType;

final class CmsEventTypeTemplate
{
    /**
     * @param string[] $defaultSectionTypes
     * @param CmsEventMediaSlotDefinition[] $mediaSlots
     */
    public function __construct(
        public readonly EventType $eventType,
        public readonly array $defaultSectionTypes,
        public readonly array $mediaSlots,
    ) {}
}
