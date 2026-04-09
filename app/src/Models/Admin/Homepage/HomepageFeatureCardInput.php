<?php

namespace App\Models\Admin\Homepage;

use App\Models\Admin\Content\AdminUploadedFile;

final class HomepageFeatureCardInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $body,
        public readonly string $imageUrl,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
