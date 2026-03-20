<?php

namespace App\Models\Cms;

use App\Models\Event;

final class CmsManagedEvent
{
    public function __construct(
        public readonly Event $event,
        public readonly ?int $pageId,
        public readonly int $sectionsCount,
    ) {}
}
