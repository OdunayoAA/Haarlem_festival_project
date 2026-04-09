<?php

namespace App\Models\Admin\Artist;

use App\Models\Admin\Content\AdminUploadedFile;

final class AdminArtistAlbumInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $description,
        public readonly string $listenUrl,
        public readonly string $buttonText,
        public readonly string $coverImage,
        public readonly AdminUploadedFile $coverUpload = new AdminUploadedFile(),
    ) {}

    public function hasContent(): bool
    {
        return $this->title !== ''
            || $this->description !== ''
            || $this->listenUrl !== ''
            || $this->buttonText !== ''
            || $this->coverImage !== ''
            || $this->coverUpload->isUploaded();
    }
}
