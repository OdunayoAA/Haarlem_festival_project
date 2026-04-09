<?php

namespace App\Models\Admin\Dance;

use App\Models\Admin\Content\AdminUploadedFile;

final class DanceLandingHeroInput
{
    public function __construct(
        public readonly string $eyebrow,
        public readonly string $title,
        public readonly string $subtitle,
        public readonly string $buttonLabel,
        public readonly string $backgroundImage,
        public readonly AdminUploadedFile $backgroundImageUpload = new AdminUploadedFile(),
    ) {}
}
