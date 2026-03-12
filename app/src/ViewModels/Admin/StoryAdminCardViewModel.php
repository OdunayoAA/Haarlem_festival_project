<?php

namespace App\ViewModels\Admin;

final class StoryAdminCardViewModel
{
    // Build one Story admin event card row.
    public function __construct(
        public string $title,
        public string $meta,
        public string $price,
        public string $time,
        public string $location,
        public string $image,
        public string $href,
    ) {}
}
