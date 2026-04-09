<?php

namespace App\Models\Admin\Yummy;

use App\Models\Admin\Content\AdminUploadedFile;

final class YummyLandingAboutInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $labelText,
        public readonly string $body,
        public readonly string $imageUrl,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
