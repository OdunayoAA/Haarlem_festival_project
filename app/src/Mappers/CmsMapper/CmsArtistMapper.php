<?php

namespace App\Mappers\CmsMapper;

use App\Enum\ArtistType;
use App\Models\Artist;
use App\Models\Cms\CmsArtistAlbumFormInput;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsManagedArtist;
use App\Models\Cms\CmsEventMediaSlotDefinition;
use App\Models\Cms\CmsEventMediaSlotInput;
use App\Repositories\Page\IPageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\Session\ISessionRepository;
use App\Services\Artist\IArtistService;
use App\Services\Event\IEventService;

final class CmsArtistMapper
{
    public function __construct(
        private IArtistService $artistService,
        private IEventService $eventService,
        private ISessionRepository $sessionRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private CmsEventMediaSchemaMapper $mediaSchemaMapper = new CmsEventMediaSchemaMapper(),
    ) {}

    // Maps the shared artist records into the admin listing model used by the CMS.
    public function mapManagedArtists(): array
    {
        $managedArtists = [];

        foreach ($this->artistService->findForDanceCms() as $artist) {
            $sessionIds = $artist->id !== null ? $this->artistService->findSessionIdsByArtistId($artist->id) : [];
            $page = $artist->slug !== null && $artist->slug !== ''
                ? $this->pageRepository->findBySlug($artist->slug)
                : null;

            $managedArtists[] = new CmsManagedArtist(
                artist: $artist,
                sessionsCount: count($sessionIds),
                eventTypeNames: $this->resolveEventTypeNamesForSessionIds($sessionIds),
                pageId: $page?->id,
                sectionsCount: $page?->id !== null ? count($this->pageSectionRepository->findByPageId($page->id)) : 0,
            );
        }

        return $managedArtists;
    }

    // Maps the real artist metadata into the form options used by the CMS artist form.
    public function mapFormOptions(): CmsArtistFormOptions
    {
        return new CmsArtistFormOptions(
            artistTypes: ArtistType::values(),
        );
    }

    // Maps one stored artist into the typed CMS artist form input.
    public function mapFormInput(Artist $artist): CmsArtistFormInput
    {
        $artistId = (int) ($artist->id ?? 0);
        $albums = $artistId > 0 ? $this->artistService->findAlbumsByArtistId($artistId) : [];
        $media = $artistId > 0 ? $this->artistService->findMediaByArtistId($artistId) : [];
        $stats = $artistId > 0 ? $this->artistService->findStatsByArtistId($artistId) : [];

        return CmsArtistFormInput::fromArtist(
            artist: $artist,
            albums: $this->mapAlbumInputs($albums),
            mediaSlots: $this->mapMediaSlots($media),
            stats: $stats,
        );
    }

    // Maps the typed CMS artist input into the stored artist model.
    public function mapArtist(CmsArtistFormInput $input, ?Artist $existingArtist, string $imagePath): Artist
    {
        return new Artist(
            id: $existingArtist?->id,
            name: $input->name,
            type: $input->type !== '' ? $input->type : null,
            slug: $input->derivedSlug() !== '' ? $input->derivedSlug() : null,
            imageUrl: $imagePath !== '' ? $imagePath : null,
            shortDescription: $input->shortDescription !== '' ? $input->shortDescription : null,
        );
    }

    /**
     * @return CmsEventMediaSlotDefinition[]
     */
    // Loads the fixed dance artist media definitions used by the public detail template.
    public function getDanceArtistMediaSlotDefinitions(): array
    {
        return $this->mediaSchemaMapper->mapForDanceArtistDetail();
    }

    // Resolves the event type labels linked to one artist through its sessions.
    private function resolveEventTypeNamesForSessionIds(array $sessionIds): array
    {
        if ($sessionIds === []) {
            return [];
        }

        $sessionsById = [];
        foreach ($this->sessionRepository->findByEventIds(array_values(array_map(static fn($event) => (int) ($event->id ?? 0), $this->eventService->findAll()))) as $session) {
            $sessionsById[$session->id] = $session;
        }

        $eventIds = [];
        foreach ($sessionIds as $sessionId) {
            if (isset($sessionsById[$sessionId])) {
                $eventIds[] = $sessionsById[$sessionId]->eventId;
            }
        }

        $labels = [];
        foreach ($this->eventService->findByIds(array_values(array_unique($eventIds))) as $event) {
            $label = trim((string) ($event->eventTypeName ?? ''));
            if ($label !== '') {
                $labels[] = $label;
            }
        }

        $labels = array_values(array_unique($labels));
        sort($labels);

        return $labels;
    }

    // Maps the stored artist albums into the typed CMS album cards used by the shared artist editor.
    private function mapAlbumInputs(array $albums): array
    {
        $mapped = [];

        foreach ($albums as $album) {
            $mapped[] = CmsArtistAlbumFormInput::fromAlbum($album, $this->resolveAlbumPreviewPath((string) ($album->coverImage ?? '')));
        }

        while (count($mapped) < 3) {
            $mapped[] = CmsArtistAlbumFormInput::empty(count($mapped) + 1);
        }

        return array_slice($mapped, 0, 3);
    }

    // Maps the stored dance artist media rows into the fixed editor slot order used by the CMS.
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

    // Resolves one editor slot value from the stored artist media rows and their public order.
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

    // Resolves one stored album cover into a renderable CMS preview path.
    private function resolveAlbumPreviewPath(string $path): string
    {
        $value = trim($path);

        if ($value === '') {
            return '';
        }

        if (str_starts_with($value, '/')) {
            return $value;
        }

        return '/assets/jazz/albums/' . ltrim($value, '/');
    }
}

