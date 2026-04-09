<?php

namespace App\Models\Admin\History;

use App\Models\Admin\Content\AdminUploadedFile;

final class HistoryLandingHeroInput
{
    public function __construct(
        public readonly string $heroTextTop,
        public readonly string $heroTextMiddle,
        public readonly string $heroTextBottom,
        public readonly string $buttonText,
        public readonly string $buttonUrl,
        public readonly string $backgroundImageUrl,
        public readonly AdminUploadedFile $backgroundImageUpload = new AdminUploadedFile(),
        public readonly string $sphereImageUrl = '',
        public readonly AdminUploadedFile $sphereImageUpload = new AdminUploadedFile(),
        public readonly string $sphereCaption = '',
    ) {}
}
