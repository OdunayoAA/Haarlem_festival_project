<?php

namespace App\ViewModels\Admin;

final class StoryAdminHighlightCardViewModel
{
    // Build one Story admin highlight card row.
    public function __construct(
        public string $title,
        public string $body,
        public string $image,
    ) {}
}
