<?php

namespace App\Models\Admin\Homepage;

use App\Models\Admin\Content\AdminUploadedFile;

final class HomepageExploreTileInput
{
    public function __construct(
        public readonly string $content,
        public readonly string $imageUrl,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
