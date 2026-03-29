<?php

namespace App\Models\Cms;

use App\Models\Artist;
use App\Models\Dance\ArtistStat;

final class CmsArtistFormInput
{
    /**
     * @param CmsArtistAlbumFormInput[] $albums
     * @param CmsEventMediaSlotInput[] $mediaSlots
     * @param ArtistStat[] $stats
     */
    public function __construct(
        public readonly ?int $id = null,
        public readonly string $name = '',
        public readonly string $type = '',
        public readonly string $shortDescription = '',
        public readonly string $imageUrl = '',
        public readonly array $albums = [],
        public readonly array $mediaSlots = [],
        public readonly array $stats = [],
        public readonly CmsUploadedFile $imageUpload = new CmsUploadedFile(),
    ) {}

    // Creates an empty artist form input for the admin create screen.
    public static function empty(array $mediaSlotDefinitions = []): self
    {
        return new self(
            albums: self::emptyAlbums(),
            mediaSlots: self::emptyMediaSlots($mediaSlotDefinitions),
            stats: self::emptyStats(),
        );
    }

    // Builds typed artist form input from the admin request and uploaded files.
    public static function fromRequest(array $request, array $files = [], array $mediaSlotDefinitions = []): self
    {
        return new self(
            id: self::parseNullableInt($request['artist_id'] ?? null),
            name: trim((string) ($request['name'] ?? '')),
            type: trim((string) ($request['type'] ?? '')),
            shortDescription: trim((string) ($request['short_description'] ?? '')),
            imageUrl: trim((string) ($request['current_image_url'] ?? '')),
            albums: self::parseAlbums($request['albums'] ?? [], $files['albums'] ?? null),
            mediaSlots: self::parseMediaSlots($request['media_slot_current'] ?? [], $files['media_slot_upload'] ?? null, $mediaSlotDefinitions),
            stats: self::parseStats($request['stats'] ?? []),
            imageUpload: CmsUploadedFile::fromArray($files['image_upload'] ?? null),
        );
    }

    /**
     * @param CmsArtistAlbumFormInput[] $albums
     * @param CmsEventMediaSlotInput[] $mediaSlots
     * @param ArtistStat[] $stats
     */
    // Builds typed artist form input from the stored artist model when editing.
    public static function fromArtist(Artist $artist, array $albums = [], array $mediaSlots = [], array $stats = []): self
    {
        return new self(
            id: $artist->id,
            name: $artist->name,
            type: trim((string) ($artist->type ?? '')),
            shortDescription: trim((string) ($artist->shortDescription ?? '')),
            imageUrl: trim((string) ($artist->imageUrl ?? '')),
            albums: $albums !== [] ? $albums : self::emptyAlbums(),
            mediaSlots: $mediaSlots,
            stats: $stats !== [] ? self::normalizeStats($stats) : self::emptyStats(),
        );
    }

    // Builds the shared slug preview from the current artist name.
    public function derivedSlug(): string
    {
        $slug = strtolower($this->name);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';

        return trim($slug, '-');
    }

    /**
     * @return CmsArtistAlbumFormInput[]
     */
    // Builds the fixed album cards used by the dance and jazz artist detail editors.
    private static function emptyAlbums(): array
    {
        return [
            CmsArtistAlbumFormInput::empty(1),
            CmsArtistAlbumFormInput::empty(2),
            CmsArtistAlbumFormInput::empty(3),
        ];
    }

    /**
     * @param CmsEventMediaSlotDefinition[] $mediaSlotDefinitions
     * @return CmsEventMediaSlotInput[]
     */
    // Builds the fixed dance detail media-slot inputs from the shared media definitions.
    private static function emptyMediaSlots(array $mediaSlotDefinitions): array
    {
        $slots = [];

        foreach ($mediaSlotDefinitions as $definition) {
            $slots[] = CmsEventMediaSlotInput::empty($definition->imageType);
        }

        return $slots;
    }

    /**
     * @param mixed $albums
     * @return CmsArtistAlbumFormInput[]
     */
    // Parses the posted album cards into the typed artist album editor rows.
    private static function parseAlbums(mixed $albums, mixed $uploads): array
    {
        if (!is_array($albums)) {
            return self::emptyAlbums();
        }

        $items = [];

        foreach ($albums as $albumIndex => $albumRequest) {
            if (!is_array($albumRequest)) {
                continue;
            }

            $items[] = CmsArtistAlbumFormInput::fromRequest(
                $albumRequest,
                self::nestedAlbumUpload($uploads, (string) $albumIndex),
                (int) $albumIndex + 1,
            );
        }

        return $items !== [] ? $items : self::emptyAlbums();
    }

    /**
     * @param mixed $currentValues
     * @param mixed $uploads
     * @param CmsEventMediaSlotDefinition[] $mediaSlotDefinitions
     * @return CmsEventMediaSlotInput[]
     */
    // Parses the posted dance detail media-slot uploads into typed slot inputs.
    private static function parseMediaSlots(mixed $currentValues, mixed $uploads, array $mediaSlotDefinitions): array
    {
        $storedValues = is_array($currentValues) ? $currentValues : [];
        $slots = [];

        foreach ($mediaSlotDefinitions as $definition) {
            $imageType = $definition->imageType;

            $slots[] = new CmsEventMediaSlotInput(
                imageType: $imageType,
                currentValue: trim((string) ($storedValues[$imageType] ?? '')),
                upload: self::nestedMediaUpload($uploads, $imageType),
            );
        }

        return $slots;
    }

    /**
     * @param mixed $stats
     * @return ArtistStat[]
     */
    // Parses the posted stat cards into the typed artist stats used by the dance detail page.
    private static function parseStats(mixed $stats): array
    {
        if (!is_array($stats)) {
            return self::emptyStats();
        }

        $items = [];

        foreach ($stats as $statIndex => $statRequest) {
            if (!is_array($statRequest)) {
                continue;
            }

            $items[] = new ArtistStat(
                id: isset($statRequest['id']) && ctype_digit((string) $statRequest['id']) ? (int) $statRequest['id'] : 0,
                artistId: 0,
                statKey: trim((string) ($statRequest['stat_key'] ?? 'stat_' . ((int) $statIndex + 1))),
                statValue: trim((string) ($statRequest['stat_value'] ?? '')),
                statLabel: trim((string) ($statRequest['stat_label'] ?? '')),
                sortOrder: isset($statRequest['sort_order']) && is_numeric((string) $statRequest['sort_order'])
                    ? (int) $statRequest['sort_order']
                    : ((int) $statIndex + 1),
            );
        }

        return $items !== [] ? self::normalizeStats($items) : self::emptyStats();
    }

    /**
     * @return ArtistStat[]
     */
    // Builds the fixed statistic cards shown by the dance artist career section.
    private static function emptyStats(): array
    {
        return [
            new ArtistStat(0, 0, 'countries', '', 'Countries played', 1),
            new ArtistStat(0, 0, 'streams', '', 'Streams worldwide', 2),
            new ArtistStat(0, 0, 'years', '', 'Years in EDM scene', 3),
        ];
    }

    /**
     * @param ArtistStat[] $stats
     * @return ArtistStat[]
     */
    // Normalizes the stat cards so the editor always renders the three expected dance stat rows.
    private static function normalizeStats(array $stats): array
    {
        $normalized = [];

        foreach ($stats as $index => $stat) {
            $normalized[] = new ArtistStat(
                id: $stat->id,
                artistId: $stat->artistId,
                statKey: trim($stat->statKey) !== '' ? $stat->statKey : 'stat_' . ($index + 1),
                statValue: $stat->statValue,
                statLabel: $stat->statLabel,
                sortOrder: $stat->sortOrder > 0 ? $stat->sortOrder : ($index + 1),
            );
        }

        if ($normalized === []) {
            return self::emptyStats();
        }

        usort($normalized, static fn(ArtistStat $left, ArtistStat $right): int => $left->sortOrder <=> $right->sortOrder);

        while (count($normalized) < 3) {
            $normalized[] = self::emptyStats()[count($normalized)];
        }

        return array_slice($normalized, 0, 3);
    }

    // Parses a nullable integer identifier from the artist form request.
    private static function parseNullableInt(mixed $value): ?int
    {
        $stringValue = trim((string) $value);

        if ($stringValue === '' || !ctype_digit($stringValue)) {
            return null;
        }

        return (int) $stringValue;
    }

    // Extracts one uploaded album cover from the nested artist album payload.
    private static function nestedAlbumUpload(mixed $uploads, string $index): CmsUploadedFile
    {
        if (!is_array($uploads)) {
            return new CmsUploadedFile();
        }

        return CmsUploadedFile::fromArray([
            'name' => $uploads['name'][$index]['cover_image_upload'] ?? '',
            'type' => $uploads['type'][$index]['cover_image_upload'] ?? '',
            'tmp_name' => $uploads['tmp_name'][$index]['cover_image_upload'] ?? '',
            'error' => $uploads['error'][$index]['cover_image_upload'] ?? UPLOAD_ERR_NO_FILE,
            'size' => $uploads['size'][$index]['cover_image_upload'] ?? 0,
        ]);
    }

    // Extracts one uploaded dance detail media file from the nested media-slot payload.
    private static function nestedMediaUpload(mixed $uploads, string $imageType): CmsUploadedFile
    {
        if (!is_array($uploads)) {
            return new CmsUploadedFile();
        }

        return CmsUploadedFile::fromArray([
            'name' => $uploads['name'][$imageType] ?? '',
            'type' => $uploads['type'][$imageType] ?? '',
            'tmp_name' => $uploads['tmp_name'][$imageType] ?? '',
            'error' => $uploads['error'][$imageType] ?? UPLOAD_ERR_NO_FILE,
            'size' => $uploads['size'][$imageType] ?? 0,
        ]);
    }
}

