<?php

namespace App\Mappers\CmsMapper;

use App\Models\ArtistAlbum;
use App\Models\Cms\ArtistFormData;
use App\Models\Cms\CmsEventMediaSlotDefinition;
use App\Models\Dance\ArtistMedia;
use App\Models\Dance\ArtistStat;

final class ArtistContentMapper
{
    public function __construct(private ArtistUploadMapper $uploadMapper) {}

    /**
     * @return ArtistAlbum[]
     */
    // Maps the submitted album cards into stored artist albums.
    public function mapAlbums(ArtistFormData $form): array
    {
        $albums = [];

        foreach ($form->albums as $index => $album) {
            if (!$album->hasContent()) {
                continue;
            }

            $albums[] = new ArtistAlbum(
                id: 0,
                artistId: $form->id ?? 0,
                title: $album->title,
                releaseDate: null,
                description: $this->albumDescription($album->description),
                coverImage: $this->albumCover($album, $index),
                listenUrl: $this->nullable($album->listenUrl),
                sortOrder: $index + 1,
                buttonText: $this->nullable($album->buttonText),
                artistName: null,
            );
        }

        return $albums;
    }

    /**
     * @param CmsEventMediaSlotDefinition[] $mediaSlotDefinitions
     * @return ArtistMedia[]
     */
    // Maps the submitted fixed detail media slots back into stored artist media rows.
    public function mapMedia(ArtistFormData $form, array $mediaSlotDefinitions): array
    {
        $definitionsByType = $this->definitionsByType($mediaSlotDefinitions);
        $media = [];

        foreach ($this->uploadMapper->resolveMediaSlotPaths($form->mediaSlots) as $imageType => $path) {
            if (trim($path) === '') {
                continue;
            }

            [$mediaType, $sortOrder] = $this->mediaTypeAndOrder($imageType);
            $definition = $definitionsByType[$imageType] ?? null;
            $media[] = new ArtistMedia(0, $form->id ?? 0, trim($path), $mediaType, $definition?->label, $sortOrder);
        }

        return $media;
    }

    /**
     * @return ArtistStat[]
     */
    // Filters the submitted stat cards down to the public stats that contain content.
    public function mapStats(ArtistFormData $form): array
    {
        return array_values(array_filter(
            $form->stats,
            static fn(ArtistStat $stat): bool => trim($stat->statValue) !== '' || trim($stat->statLabel) !== '',
        ));
    }

    // Resolves one submitted album cover into the stored public path.
    private function albumCover(object $album, int $index): ?string
    {
        return $this->nullable($this->uploadMapper->resolveAlbumCoverPath($album, $index + 1));
    }

    // Normalizes one album description so empty editor markup never renders publicly. //
    private function albumDescription(string $value): ?string
    {
        $normalized = trim(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return $normalized !== '' ? $normalized : null;
    }

    /**
     * @param CmsEventMediaSlotDefinition[] $mediaSlotDefinitions
     * @return array<string, CmsEventMediaSlotDefinition>
     */
    // Builds the media-slot lookup used when mapping fixed artist media rows.
    private function definitionsByType(array $mediaSlotDefinitions): array
    {
        $definitionsByType = [];

        foreach ($mediaSlotDefinitions as $definition) {
            $definitionsByType[$definition->imageType] = $definition;
        }

        return $definitionsByType;
    }

    /**
     * @return array{0:string,1:int}
     */
    // Resolves one fixed editor slot back to the stored artist media type and sort order.
    private function mediaTypeAndOrder(string $imageType): array
    {
        if (preg_match('/^(top_song|top_album|gallery)_(\d+)$/', $imageType, $matches) === 1) {
            return [$matches[1], (int) $matches[2]];
        }

        return [$imageType, 1];
    }

    // Converts one empty editor string into the nullable database value.
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
