<?php

namespace App\Services\Admin\Jazz;

use App\Enum\EventType;
use App\Exceptions\NotFoundException;
use App\Mappers\Jazz\JazzLandingRequestMapper;
use App\Mappers\Jazz\JazzLandingSectionMapper;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\Jazz\JazzDetailPageState;
use App\Models\Admin\Jazz\JazzLandingPageState;
use App\Models\Database\Content\Page;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Event\EventCrudService;
use App\Services\Admin\Support\AdminUploadStorage;

final class JazzAdminService implements IJazzAdminService
{
    private const LANDING_CODE = 'landing-jazz';

    public static function createDefault(): self
    {
        $uploads = new AdminUploadStorage();
        return new self(
            new PageRepository(),
            new PageSectionRepository(),
            new JazzLandingSectionMapper(),
            new JazzLandingRequestMapper($uploads),
            $uploads,
            EventCrudService::createDefault(EventType::Jazz),
            JazzDetailPageService::createDefault(),
        );
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private JazzLandingSectionMapper $landingSections,
        private JazzLandingRequestMapper $landingRequests,
        private AdminUploadStorage $uploads,
        private EventCrudService $events,
        private IJazzDetailPageService $detailPages,
    ) {}

    // Get: Loads the Jazz landing page state. //
    public function getLandingPageState(): JazzLandingPageState
    {
        $page = $this->loadLandingPage();
        return new JazzLandingPageState(
            trim((string) ($page->title ?? '')),
            trim((string) ($page->slug ?? '')),
            $this->landingSections->toInput($this->loadLandingSections((int) $page->id)),
        );
    }

    // Post: Updates the Jazz landing page state. //
    public function updateLandingPage(array $post, array $files): JazzLandingPageState
    {
        $page = $this->loadLandingPage();
        $sections = $this->loadLandingSections((int) $page->id);
        $stored = $this->landingSections->toInput($sections);
        $input = $this->landingRequests->fromRequest($post, $files, $stored);
        $this->landingSections->apply($sections, $input, fn(string $path, mixed $file): ?string => $this->storePath($path, $file));
        $this->saveSections($sections);
        return $this->getLandingPageState();
    }

    // Get: Loads one Jazz detail page state. //
    public function getDetailPageState(int $eventId): JazzDetailPageState
    {
        return $this->detailPages->getState($eventId);
    }

    // Post: Updates one Jazz detail page state. //
    public function updateDetailPage(int $eventId, array $post, array $files): JazzDetailPageState
    {
        return $this->detailPages->update($eventId, $post, $files);
    }

    // Get: Loads the Jazz event list. //
    public function getEvents(): array
    {
        return $this->events->getEvents();
    }

    // Get: Loads the Jazz create-event state. //
    public function getCreateEventState(): AdminEventFormState
    {
        return $this->events->getCreateState();
    }

    // Post: Loads the submitted Jazz create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedCreateState($post, $files);
    }

    // Get: Loads one Jazz edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState
    {
        return $this->events->getEditState($eventId);
    }

    // Post: Loads the submitted Jazz edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedEditState($eventId, $post, $files);
    }

    // Post: Stores one Jazz event. //
    public function createEvent(AdminEventFormState $state, int $userId): int
    {
        return $this->events->create($state, $userId);
    }

    // Post: Updates one Jazz event. //
    public function updateEvent(AdminEventFormState $state): bool
    {
        return $this->events->update($state);
    }

    // Post: Deletes one Jazz event. //
    public function deleteEvent(int $eventId): void
    {
        $this->events->delete($eventId);
    }

    // Loads the Jazz landing page row. //
    private function loadLandingPage(): Page
    {
        $page = $this->pageRepository->findStandaloneByDefinitionCode(self::LANDING_CODE);
        if ($page !== null) {
            return $page;
        }
        throw new NotFoundException('The selected page could not be found.');
    }

    // Loads the stored Jazz landing sections by type. //
    private function loadLandingSections(int $pageId): array
    {
        $items = [];
        foreach ($this->pageSectionRepository->findByPageId($pageId) as $section) {
            $items[$section->sectionType] = $section;
        }
        return $items;
    }

    // Stores one uploaded Jazz landing image path safely. //
    private function storePath(string $value, mixed $file): ?string
    {
        if ($file?->isUploaded() === true) {
            return $this->uploads->storeUploadedFile($file);
        }
        return $this->nullable($value);
    }

    // Stores the updated Jazz landing sections. //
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
