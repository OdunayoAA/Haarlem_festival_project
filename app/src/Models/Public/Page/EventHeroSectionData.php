<?php

namespace App\Models\Public\Page;

use App\Models\Database\Event\Event;
use App\Models\Public\Yummy\YummyHero;

final class EventHeroSectionData
{
    public function __construct(
        public readonly Event $event,
        public readonly string $detail_hero,
        public readonly string $videoUrl,
        public readonly ?YummyHero $hero = null,
    ) {}
}
