<?php

namespace App\ViewModels\Admin\Artists;

use App\Models\Admin\Artist\AdminArtistSummary;

final class ArtistListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $type,
        public readonly string $slug,
        public readonly string $imageUrl,
        public readonly int $sessionsCount,
        public readonly string $editUrl,
        public readonly string $detailEditUrl,
        public readonly int $sectionsCount,
        public readonly string $deleteAction,
    ) {}

    // Builds one artist library row from the new artist summary. //
    public static function fromSummary(AdminArtistSummary $summary): self
    {
        $artist = $summary->artist;

        return new self(
            id: (int) ($artist->id ?? 0),
            name: $artist->name,
            type: trim((string) ($artist->type ?? '')) !== '' ? (string) ($artist->type ?? '') : 'No type',
            slug: trim((string) ($artist->slug ?? '')),
            imageUrl: trim((string) ($artist->imageUrl ?? '')),
            sessionsCount: $summary->sessionsCount,
            editUrl: '/admin/dance/artists/' . (int) ($artist->id ?? 0) . '/edit',
            detailEditUrl: '/admin/dance/artists/' . (int) ($artist->id ?? 0) . '/page',
            sectionsCount: $summary->sectionsCount,
            deleteAction: '/admin/dance/artists/' . (int) ($artist->id ?? 0) . '/delete',
        );
    }
}
