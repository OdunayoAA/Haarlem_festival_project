<?php

namespace App\Models\Admin\Homepage;

use App\Models\Admin\Content\AdminUploadedFile;

final class HomepageHeroInput
{
    public function __construct(
        public readonly string $eyebrow,
        public readonly string $wordmark,
        public readonly string $ribbonText,
        public readonly string $imageAlt,
        public readonly string $imageUrl,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
