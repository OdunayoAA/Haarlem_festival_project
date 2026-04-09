<?php

namespace App\Models\AdminStory;

use App\Models\AdminContent\AdminUploadedFile;

final class StoryGalleryImageInput
{
    public function __construct(
        public readonly string $imageUrl,
        public readonly string $altText,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
