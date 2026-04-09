<?php

namespace App\Models\Admin\Artist;

use App\Models\Admin\Content\AdminUploadedFile;

final class AdminArtistFormInput
{
    /**
     * @param AdminArtistMediaInput[] $mediaSlots
     * @param AdminArtistAlbumInput[] $albums
     * @param AdminArtistStatInput[] $stats
     */
    public function __construct(
        public readonly string $name,
        public readonly string $type,
        public readonly string $imageUrl,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
        public readonly array $mediaSlots = [],
        public readonly array $albums = [],
        public readonly array $stats = [],
    ) {}

    public function derivedSlug(): string
    {
        $value = strtolower(trim($this->name));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim($value, '-');
    }
}
