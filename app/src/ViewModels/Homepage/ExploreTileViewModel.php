<?php

namespace App\ViewModels\Homepage;

final class ExploreTileViewModel
{
    public function __construct(
        public string $mode,
        public string $text,
        public string $imagePath,
        public string $imageAlt,
    ) {}
}