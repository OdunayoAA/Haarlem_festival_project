<?php

namespace App\Models\Admin\Jazz;

use App\Models\Admin\Content\AdminUploadedFile;

final class JazzLandingHeroInput
{
    public function __construct(
        public readonly string $eyebrow,
        public readonly string $title,
        public readonly string $tagline,
        public readonly string $buttonText,
        public readonly string $backgroundImage,
        public readonly AdminUploadedFile $backgroundImageUpload = new AdminUploadedFile(),
    ) {}
}
