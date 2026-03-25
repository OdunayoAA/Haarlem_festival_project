<?php

namespace App\ViewModels\Story;

final class StoryFilterViewModel
{
    public function __construct(
        public string $key,
        public string $label,
    ) {}
}