<?php

namespace App\Models\Public\Page;

use App\Models\Database\Event\Event;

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
