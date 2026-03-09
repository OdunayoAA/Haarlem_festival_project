<?php

namespace App\ViewModels\Admin;

final class StoryAdminGalleryItemViewModel
{
    public function __construct(
        public string $image,
        public string $caption,
    ) {}
}
