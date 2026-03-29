<?php

namespace App\Models\Page;

use App\Models\Event;
use App\Models\Yummy\YummyHero;

final class EventHeroSectionData
{
    public function __construct(
        public readonly Event $event,
        public readonly string $detail_hero,
        public readonly string $videoUrl,
        public readonly ?YummyHero $hero = null,
    ) {}
}
