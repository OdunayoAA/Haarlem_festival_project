<?php

namespace App\ViewModels\Admin;

final class StoryAdminCardViewModel
{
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
