<?php

namespace App\ViewModels\Admin\Artists;

use App\Models\Cms\CmsManagedArtist;

final class ArtistListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $type,
        public readonly string $slug,
        public readonly string $imageUrl,
        public readonly int $sessionsCount,
        public readonly string $eventTypesLabel,
        public readonly string $editUrl,
        public readonly int $sectionsCount,
    ) {}

    // Builds one artist library row from the typed managed artist model.
    public static function fromManagedArtist(CmsManagedArtist $managedArtist): self
    {
        $artist = $managedArtist->artist;

        return new self(
            id: (int) ($artist->id ?? 0),
            name: $artist->name,
            type: trim((string) ($artist->type ?? '')) !== '' ? (string) ($artist->type ?? '') : 'No type',
            slug: trim((string) ($artist->slug ?? '')),
            imageUrl: trim((string) ($artist->imageUrl ?? '')),
            sessionsCount: $managedArtist->sessionsCount,
            eventTypesLabel: $managedArtist->eventTypeNames === [] ? 'Not linked to sessions yet' : implode(' | ', $managedArtist->eventTypeNames),
            editUrl: '/admin/artists/' . (int) ($artist->id ?? 0) . '/edit',
            sectionsCount: $managedArtist->sectionsCount,
        );
    }
}
