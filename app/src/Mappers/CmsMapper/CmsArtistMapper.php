<?php

namespace App\Mappers\CmsMapper;

use App\Enum\ArtistType;
use App\Models\Artist;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsArtistSessionOption;
use App\Models\Cms\CmsManagedArtist;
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
    ) {}

    // Maps the shared artist records into the admin listing model used by the CMS.
    public function mapManagedArtists(): array
    {
        $managedArtists = [];

        foreach ($this->artistService->findAll() as $artist) {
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

    // Maps the real artist/session data into the form options used by the CMS artist form.
    public function mapFormOptions(): CmsArtistFormOptions
    {
        return new CmsArtistFormOptions(
            artistTypes: ArtistType::values(),
            sessionOptions: $this->buildSessionOptions(),
        );
    }

    // Maps one stored artist into the typed CMS artist form input.
    public function mapFormInput(Artist $artist): CmsArtistFormInput
    {
        $sessionIds = $artist->id !== null ? $this->artistService->findSessionIdsByArtistId($artist->id) : [];

        return CmsArtistFormInput::fromArtist($artist, $sessionIds);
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

    // Syncs the shared session links for one artist after a CMS save.
    public function syncSessionLinks(int $artistId, array $existingSessionIds, array $requestedSessionIds): void
    {
        foreach (array_diff($existingSessionIds, $requestedSessionIds) as $sessionId) {
            $this->artistService->detachFromSession((int) $sessionId, $artistId);
        }

        foreach (array_diff($requestedSessionIds, $existingSessionIds) as $sessionId) {
            $this->artistService->attachToSession((int) $sessionId, $artistId);
        }
    }

    // Builds the real session choices used to attach artists in the CMS.
    private function buildSessionOptions(): array
    {
        $events = $this->eventService->findAll();
        $eventIds = array_values(array_map(
            static fn($event): int => (int) ($event->id ?? 0),
            array_filter($events, static fn($event): bool => ($event->id ?? 0) > 0),
        ));
        $sessions = $this->sessionRepository->findByEventIds($eventIds);
        $eventsById = [];

        foreach ($events as $event) {
            if ($event->id !== null) {
                $eventsById[$event->id] = $event;
            }
        }

        $options = [];

        foreach ($sessions as $session) {
            $event = $eventsById[$session->eventId] ?? null;
            if ($event === null) {
                continue;
            }

            $options[] = new CmsArtistSessionOption(
                sessionId: $session->id,
                eventTypeName: trim((string) ($event->eventTypeName ?? 'Event')),
                eventTitle: $event->title,
                sessionLabel: $session->sessionDate . ' | ' . substr($session->startTime, 0, 5) . '-' . substr($session->endTime, 0, 5),
            );
        }

        usort($options, static fn(CmsArtistSessionOption $left, CmsArtistSessionOption $right): int => [$left->eventTypeName, $left->eventTitle, $left->sessionLabel] <=> [$right->eventTypeName, $right->eventTitle, $right->sessionLabel]);

        return $options;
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
}
