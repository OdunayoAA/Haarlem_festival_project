<?php

namespace App\Models\AdminArtist;

use App\Models\AdminContent\AdminUploadedFile;

final class AdminArtistMediaInput
{
    public function __construct(
        public readonly string $imageType,
        public readonly string $label,
        public readonly string $helpText,
        public readonly string $currentValue,
        public readonly AdminUploadedFile $upload = new AdminUploadedFile(),
    ) {}
}
