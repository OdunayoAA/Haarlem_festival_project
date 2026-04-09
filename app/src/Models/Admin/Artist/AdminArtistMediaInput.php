<?php

namespace App\Models\Admin\Artist;

use App\Models\Admin\Content\AdminUploadedFile;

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
