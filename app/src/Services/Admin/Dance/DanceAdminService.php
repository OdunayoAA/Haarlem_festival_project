<?php

namespace App\Services\Admin\Dance;

use App\Enum\EventType;
use App\Exceptions\NotFoundException;
use App\Mappers\Dance\DanceLandingRequestMapper;
use App\Mappers\Dance\DanceLandingSectionMapper;
use App\Models\Admin\Artist\AdminArtistFormState;
use App\Models\Admin\Dance\DanceArtistPageState;
use App\Models\Admin\Dance\DanceLandingPageState;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Database\Content\Page;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Event\EventCrudService;
use App\Services\Admin\Support\AdminUploadStorage;

final class DanceAdminService implements IDanceAdminService
{
    private const LANDING_CODE = 'landing-dance';

    public static function createDefault(): self
    {
        $uploads = new AdminUploadStorage();
        return new self(
            new PageRepository(),
            new PageSectionRepository(),
            new DanceLandingSectionMapper(),
            new DanceLandingRequestMapper($uploads),
            $uploads,
            EventCrudService::createDefault(EventType::Dance),
            DanceArtistCrudService::createDefault(),
            DanceArtistPageService::createDefault(),
        );
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private DanceLandingSectionMapper $landingSections,
        private DanceLandingRequestMapper $landingRequests,
        private AdminUploadStorage $uploads,
        private EventCrudService $events,
        private DanceArtistCrudService $artists,
        private IDanceArtistPageService $artistPages,
    ) {}

    // Get: Loads the Dance landing page state. //
    public function getLandingPageState(): DanceLandingPageState
    {
        $page = $this->loadLandingPage();
        return new DanceLandingPageState(
            trim((string) ($page->title ?? '')),
            trim((string) ($page->slug ?? '')),
            $this->landingSections->toInput($this->loadLandingSections((int) $page->id)),
        );
    }

    // Post: Updates the Dance landing page state. //
    public function updateLandingPage(array $post, array $files): DanceLandingPageState
    {
        $page = $this->loadLandingPage();
        $sections = $this->loadLandingSections((int) $page->id);
        $stored = $this->landingSections->toInput($sections);
        $input = $this->landingRequests->fromRequest($post, $files, $stored);
        $this->landingSections->apply($sections, $input, fn(string $path, mixed $file): ?string => $this->storePath($path, $file));
        $this->saveSections($sections);
        return $this->getLandingPageState();
    }

    // Get: Loads the Dance event list. //
    public function getEvents(): array
    {
        return $this->events->getEvents();
    }

    // Get: Loads the Dance create-event state. //
    public function getCreateEventState(): AdminEventFormState
    {
        return $this->events->getCreateState();
    }

    // Post: Loads the submitted Dance create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedCreateState($post, $files);
    }

    // Get: Loads one Dance edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState
    {
        return $this->events->getEditState($eventId);
    }

    // Post: Loads the submitted Dance edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedEditState($eventId, $post, $files);
    }

    // Post: Stores one Dance event. //
    public function createEvent(AdminEventFormState $state, int $userId): int
    {
        return $this->events->create($state, $userId);
    }

    // Post: Updates one Dance event. //
    public function updateEvent(AdminEventFormState $state): bool
    {
        return $this->events->update($state);
    }

    // Post: Deletes one Dance event. //
    public function deleteEvent(int $eventId): void
    {
        $this->events->delete($eventId);
    }

    // Get: Loads the Dance artist list. //
    public function getArtists(): array
    {
        return $this->artists->getArtists();
    }

    // Get: Loads the Dance create-artist state. //
    public function getCreateArtistState(): AdminArtistFormState
    {
        return $this->artists->getCreateState();
    }

    // Post: Loads the submitted Dance create-artist state. //
    public function getSubmittedCreateArtistState(array $post, array $files): AdminArtistFormState
    {
        return $this->artists->getSubmittedCreateState($post, $files);
    }

    // Get: Loads one Dance edit-artist state. //
    public function getEditArtistState(int $artistId): AdminArtistFormState
    {
        return $this->artists->getEditState($artistId);
    }

    // Post: Loads the submitted Dance edit-artist state. //
    public function getSubmittedEditArtistState(int $artistId, array $post, array $files): AdminArtistFormState
    {
        return $this->artists->getSubmittedEditState($artistId, $post, $files);
    }

    // Post: Stores one Dance artist. //
    public function createArtist(AdminArtistFormState $state, int $userId): int
    {
        return $this->artists->create($state, $userId);
    }

    // Post: Updates one Dance artist. //
    public function updateArtist(AdminArtistFormState $state): bool
    {
        return $this->artists->update($state);
    }

    // Post: Deletes one Dance artist. //
    public function deleteArtist(int $artistId): void
    {
        $this->artists->delete($artistId);
    }

    // Get: Loads one Dance artist detail page state. //
    public function getArtistPageState(int $artistId): DanceArtistPageState
    {
        return $this->artistPages->getArtistPageState($artistId);
    }

    // Post: Updates one Dance artist detail page state. //
    public function updateArtistPage(int $artistId, array $post, array $files): DanceArtistPageState
    {
        return $this->artistPages->updateArtistPage($artistId, $post);
    }

    // Loads the Dance landing page row. //
    private function loadLandingPage(): Page
    {
        $page = $this->pageRepository->findStandaloneByDefinitionCode(self::LANDING_CODE);
        if ($page !== null) {
            return $page;
        }
        throw new NotFoundException('The selected page could not be found.');
    }

    // Loads the stored Dance landing sections by type. //
    private function loadLandingSections(int $pageId): array
    {
        $items = [];
        foreach ($this->pageSectionRepository->findByPageId($pageId) as $section) {
            $items[$section->sectionType] = $section;
        }
        return $items;
    }

    // Stores the uploaded Dance landing image path safely. //
    private function storePath(string $value, mixed $file): ?string
    {
        if ($file?->isUploaded() === true) {
            return $this->uploads->storeUploadedFile($file);
        }
        return $this->nullable($value);
    }

    // Stores the updated Dance landing sections. //
    private function saveSections(array $sections): void
    {
        foreach ($sections as $section) {
            $this->pageSectionRepository->update($section);
        }
    }

    // Converts one form value into a nullable DB string. //
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
