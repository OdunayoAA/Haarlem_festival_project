<?php

namespace App\Models\Admin\Story;

use App\Models\Admin\Content\AdminUploadedFile;

final class StoryGalleryImageInput
{
    public function __construct(
        public readonly string $imageUrl,
        public readonly string $altText,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
