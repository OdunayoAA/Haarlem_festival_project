<?php

namespace App\Models\Public\Page;

use App\Models\Database\Event\Event;
use App\Models\Database\Commerce\FestivalPass;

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
