<?php

namespace App\Models\Admin\Story;

use App\Models\Admin\Content\AdminUploadedFile;

final class StoryLandingHeroInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $imageUrl,
        public readonly string $eyebrow,
        public readonly string $subline,
        public readonly string $subtitle,
        public readonly string $imageAlt,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
