<?php

namespace App\Models\Admin\Homepage;

use App\Models\Admin\Content\AdminUploadedFile;

final class HomepageNightlifeCardInput
{
    public function __construct(
        public readonly string $labelText,
        public readonly string $title,
        public readonly string $body,
        public readonly string $buttonText,
        public readonly string $buttonUrl,
        public readonly string $imageUrl,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
