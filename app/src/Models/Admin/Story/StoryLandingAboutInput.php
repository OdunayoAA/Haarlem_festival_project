<?php

namespace App\Models\Admin\Story;

use App\Models\Admin\Content\AdminUploadedFile;

final class StoryLandingAboutInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $subtitle,
        public readonly string $labelText,
        public readonly string $body,
        public readonly string $buttonText,
        public readonly string $buttonUrl,
        public readonly string $imageUrl,
        public readonly string $imageCardLabel,
        public readonly string $imageAlt,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
