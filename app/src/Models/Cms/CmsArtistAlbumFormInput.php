<?php

namespace App\Models\Cms;

use App\Models\ArtistAlbum;

final class CmsArtistAlbumFormInput
{
    public function __construct(
        public readonly string $title = '',
        public readonly string $releaseDate = '',
        public readonly string $description = '',
        public readonly string $coverImage = '',
        public readonly string $listenUrl = '',
        public readonly string $sortOrder = '',
        public readonly string $buttonText = '',
        public readonly CmsUploadedFile $coverImageUpload = new CmsUploadedFile(),
    ) {}

    // Builds one empty artist album card for the CMS editor.
    public static function empty(int $sortOrder = 0): self
    {
        return new self(sortOrder: $sortOrder > 0 ? (string) $sortOrder : '');
    }

    // Builds one typed album card from the submitted artist form request.
    public static function fromRequest(array $request, CmsUploadedFile $coverImageUpload, int $fallbackSortOrder): self
    {
        return new self(
            title: trim((string) ($request['title'] ?? '')),
            releaseDate: trim((string) ($request['release_date'] ?? '')),
            description: trim((string) ($request['description'] ?? '')),
            coverImage: trim((string) ($request['current_cover_image'] ?? '')),
            listenUrl: trim((string) ($request['listen_url'] ?? '')),
            sortOrder: trim((string) ($request['sort_order'] ?? (string) $fallbackSortOrder)),
            buttonText: trim((string) ($request['button_text'] ?? '')),
            coverImageUpload: $coverImageUpload,
        );
    }

    // Builds one typed album card from the stored artist album model.
    public static function fromAlbum(ArtistAlbum $album, string $coverImage): self
    {
        return new self(
            title: $album->title,
            releaseDate: trim((string) ($album->releaseDate ?? '')),
            description: trim((string) ($album->description ?? '')),
            coverImage: $coverImage,
            listenUrl: trim((string) ($album->listenUrl ?? '')),
            sortOrder: (string) $album->sortOrder,
            buttonText: trim((string) ($album->buttonText ?? '')),
        );
    }

    // Detects whether this album card contains any actual public content.
    public function hasContent(): bool
    {
        return $this->title !== ''
            || $this->releaseDate !== ''
            || $this->description !== ''
            || $this->coverImage !== ''
            || $this->listenUrl !== ''
            || $this->buttonText !== ''
            || $this->coverImageUpload->hasUpload();
    }
}
