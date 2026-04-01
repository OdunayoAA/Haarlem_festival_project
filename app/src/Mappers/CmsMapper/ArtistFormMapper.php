<?php

namespace App\Mappers\CmsMapper;

use App\Enum\ArtistType;
use App\Models\Artist;
use App\Models\Cms\ArtistAlbumFormData;
use App\Models\Cms\ArtistFormData;
use App\Models\Cms\ArtistFormOptions;
use App\Models\Cms\ManagedArtist;
use App\Models\Cms\CmsEventMediaSlotDefinition;
use App\Models\Cms\CmsEventMediaSlotInput;

final class ArtistFormMapper
{
    public function __construct(
        private CmsEventMediaSchemaMapper $mediaSchemaMapper = new CmsEventMediaSchemaMapper(),
    ) {}

    // Maps one managed artist row for the artist library.
    public function mapManagedArtist(Artist $artist, int $sessionsCount, array $eventTypeNames, ?int $pageId, int $sectionsCount): ManagedArtist
    {
        return new ManagedArtist(
            artist: $artist,
            sessionsCount: $sessionsCount,
            eventTypeNames: $eventTypeNames,
            pageId: $pageId,
            sectionsCount: $sectionsCount,
        );
    }

    // Maps the artist form options used by the editor.
    public function mapFormOptions(): ArtistFormOptions
    {
        return new ArtistFormOptions(
            artistTypes: ArtistType::values(),
        );
    }

    // Maps one stored artist into the editable artist form.
    public function mapFormData(Artist $artist, array $albums, array $media, array $stats): ArtistFormData
    {
        return ArtistFormData::fromArtist(
            artist: $artist,
            albums: $this->mapAlbumData($albums),
            mediaSlots: $this->mapMediaSlots($media),
            stats: $stats,
        );
    }

    // Maps the editable artist form back into the stored artist model.
    public function mapArtist(ArtistFormData $form, ?Artist $existingArtist, string $imagePath): Artist
    {
        return new Artist(
            id: $existingArtist?->id,
            name: $form->name,
            type: $form->type !== '' ? $form->type : null,
            slug: $form->derivedSlug() !== '' ? $form->derivedSlug() : null,
            imageUrl: $imagePath !== '' ? $imagePath : null,
            shortDescription: $form->shortDescription !== '' ? $form->shortDescription : null,
        );
    }

    /**
     * @return CmsEventMediaSlotDefinition[]
     */
    // Loads the fixed dance artist media definitions used by the editor.
    public function getDanceArtistMediaSlotDefinitions(): array
    {
        return $this->mediaSchemaMapper->mapForDanceArtistDetail();
    }

    // Maps the stored artist albums into the editor album cards.
    private function mapAlbumData(array $albums): array
    {
        $mapped = [];

        foreach ($albums as $album) {
            $mapped[] = ArtistAlbumFormData::fromAlbum($album, $this->resolveAlbumPreviewPath((string) ($album->coverImage ?? '')));
        }

        while (count($mapped) < 3) {
            $mapped[] = ArtistAlbumFormData::empty(count($mapped) + 1);
        }

        return array_slice($mapped, 0, 3);
    }

    // Maps the stored artist media rows into the fixed editor slot order.
    private function mapMediaSlots(array $media): array
    {
        $grouped = [];

        foreach ($media as $item) {
            $grouped[$item->mediaType][] = $item;
        }

        foreach ($grouped as $mediaType => $items) {
            usort($items, static fn($left, $right): int => ($left->sortOrder ?? 0) <=> ($right->sortOrder ?? 0));
            $grouped[$mediaType] = $items;
        }

        $slots = [];

        foreach ($this->getDanceArtistMediaSlotDefinitions() as $definition) {
            $slots[] = new CmsEventMediaSlotInput(
                imageType: $definition->imageType,
                currentValue: $this->resolveStoredMediaValue($grouped, $definition->imageType),
            );
        }

        return $slots;
    }

    // Resolves one editor slot value from the stored artist media rows.
    private function resolveStoredMediaValue(array $groupedMedia, string $imageType): string
    {
        if (preg_match('/^(top_song|top_album|gallery)_(\d+)$/', $imageType, $matches) === 1) {
            $baseType = $matches[1];
            $index = (int) $matches[2] - 1;
            $item = $groupedMedia[$baseType][$index] ?? null;

            return trim((string) ($item->fileName ?? ''));
        }

        $item = $groupedMedia[$imageType][0] ?? null;

        return trim((string) ($item->fileName ?? ''));
    }

    // Resolves one stored album cover into a renderable preview path.
    private function resolveAlbumPreviewPath(string $path): string
    {
        $value = trim($path);

        if ($value === '') {
            return '';
        }

        if (str_starts_with($value, '/')) {
            return $value;
        }

        return '/uploads/' . ltrim($value, '/');
    }
}

