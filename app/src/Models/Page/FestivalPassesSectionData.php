<?php

namespace App\Models\Page;

use App\Models\Event;
use App\Models\FestivalPass;

final class FestivalPassesSectionData
{
    /**
     * @param FestivalPass[] $passes
     */
    public function __construct(
        public readonly ?Event $event,
        public readonly array $passes,
    ) {}
}
