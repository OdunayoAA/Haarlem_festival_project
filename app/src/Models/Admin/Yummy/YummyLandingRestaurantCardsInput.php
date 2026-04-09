<?php

namespace App\Models\Admin\Yummy;

final class YummyLandingRestaurantCardsInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $body,
    ) {}
}
