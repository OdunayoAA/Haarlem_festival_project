<?php

namespace App\Dto\Homepage;

final class HomepageData
{
    public function __construct(
        public array $hero,
        public array $stats,
        public array $about,
        public array $explore,
        public array $exploreTiles,
        public array $history,
        public array $stories,
        public array $promoJazz,
        public array $promoLate,
        public array $food,
        public array $locations,
    ) {}
}