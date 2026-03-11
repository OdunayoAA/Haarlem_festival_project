<?php

namespace App\ViewModels\Admin;

final class StoryAdminGalleryItemViewModel
{
    // Build one Story admin gallery item row.
    public function __construct(
        public string $image,
        public string $caption,
    ) {}
}
