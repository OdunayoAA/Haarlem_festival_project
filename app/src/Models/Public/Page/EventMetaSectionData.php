<?php

namespace App\Models\Public\Page;

use App\Models\Database\Event\Event;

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
