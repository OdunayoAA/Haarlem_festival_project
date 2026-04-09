<?php

namespace App\Models\Public\Page;

use App\Models\Database\Content\Image;

final class EventTypeCard
{
    /**
     * @param array<int, mixed> $sessions
     */
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly ?Image $card_image,
        public readonly array $sessions,
        public readonly ?float $min_price,
    ) {}
}
