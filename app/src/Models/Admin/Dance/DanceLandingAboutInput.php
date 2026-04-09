<?php

namespace App\Models\Admin\Dance;

use App\Models\Admin\Content\AdminUploadedFile;

final class DanceLandingAboutInput
{
    public function __construct(
        public readonly string $eyebrow,
        public readonly string $title,
        public readonly string $body,
        public readonly string $imageCardLabel,
        public readonly string $imageCardTitle,
        public readonly string $imageUrl,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
