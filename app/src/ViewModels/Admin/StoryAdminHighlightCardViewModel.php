<?php

namespace App\ViewModels\Admin;

final class StoryAdminHighlightCardViewModel
{
    public function __construct(
        public string $title,
        public string $body,
        public string $image,
    ) {}
}
