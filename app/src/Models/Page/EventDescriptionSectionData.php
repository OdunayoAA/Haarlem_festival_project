<?php

namespace App\Models\Page;

use App\Models\Event;

final class EventDescriptionSectionData
{
    /**
     * @param array<int, mixed> $artists
     */
    public function __construct(
        public readonly Event $event,
        public readonly array $artists,
    ) {}
}
