<?php

namespace App\Models\AdminStory;

use App\Models\AdminContent\AdminUploadedFile;

final class StoryHighlightCardInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $body,
        public readonly string $imageUrl,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
