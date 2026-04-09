<?php

namespace App\Models\Public\Page;

use App\Models\Database\Event\Session;

final class YummyRestaurantCard
{
    /**
     * @param string[] $cuisines
     * @param Session[] $sessions
     */
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly ?string $description,
        public readonly string $location,
        public readonly string $address,
        public readonly array $cuisines,
        public readonly string $hero_image,
        public readonly string $card_image,
        public readonly array $sessions,
        public readonly ?float $min_price,
        public readonly ?float $max_price,
        public readonly ?float $lat = null,
        public readonly ?float $lng = null,
    ) {}
}
