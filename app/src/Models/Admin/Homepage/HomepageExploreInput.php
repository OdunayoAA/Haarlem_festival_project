<?php

namespace App\Models\Admin\Homepage;

final class HomepageExploreInput
{
    public function __construct(
        public readonly string $labelText,
        public readonly string $title,
        public readonly string $body,
        public readonly string $buttonText,
        public readonly string $buttonUrl,
    ) {}
}
