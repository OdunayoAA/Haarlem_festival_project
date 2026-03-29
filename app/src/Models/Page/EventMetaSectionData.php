<?php

namespace App\Models\Page;

use App\Models\Event;

final class EventMetaSectionData
{
    /**
     * @param EventMetaSession[] $sessions
     */
    public function __construct(
        public readonly Event $event,
        public readonly array $sessions,
        public readonly ?float $min_price,
    ) {}
}
