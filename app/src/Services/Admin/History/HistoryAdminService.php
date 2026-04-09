<?php

namespace App\Services\Admin\History;

use App\Enum\EventType;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\History\HistoryDetailPageState;
use App\Mappers\History\HistoryLandingRequestMapper;
use App\Mappers\History\HistoryLandingSectionMapper;
use App\Models\Admin\History\HistoryLandingPageState;
use App\Models\Database\Content\Page;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Event\EventCrudService;
use App\Services\Admin\Support\AdminUploadStorage;

final class HistoryAdminService implements IHistoryAdminService
{
    private const LANDING_CODE = 'landing-history';
    public static function createDefault(): self
    {
        $uploads = new AdminUploadStorage();
        return new self(
            new PageRepository(),
            new PageSectionRepository(),
            new HistoryLandingSectionMapper(),
            new HistoryLandingRequestMapper($uploads),
            $uploads,
            EventCrudService::createDefault(EventType::History),
            HistoryDetailPageService::createDefault(),
        );
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private HistoryLandingSectionMapper $landingSections,
        private HistoryLandingRequestMapper $landingRequests,
        private AdminUploadStorage $uploads,
        private EventCrudService $events,
        private IHistoryDetailPageService $detailPages,
    ) {}

    // Get: Loads the History landing page state. //
    public function getLandingPageState(): HistoryLandingPageState
    {
        $page = $this->loadLandingPage();
        return new HistoryLandingPageState(trim((string) ($page->title ?? '')), trim((string) ($page->slug ?? '')), $this->landingSections->toInput($this->loadLandingSections((int) $page->id)));
    }

    // Post: Updates the History landing page state. //
    public function updateLandingPage(array $post, array $files): HistoryLandingPageState
    {
        $page = $this->loadLandingPage();
        $sections = $this->loadLandingSections((int) $page->id);
        $stored = $this->landingSections->toInput($sections);
        $input = $this->landingRequests->fromRequest($post, $files, $stored);
        $this->landingSections->apply($sections, $input, fn(string $path, mixed $file): ?string => $this->storePath($path, $file));
        $this->saveSections($sections);
        return $this->getLandingPageState();
    }

    // Get: Loads one History detail page state. //
    public function getDetailPageState(int $eventId): HistoryDetailPageState
    {
        return $this->detailPages->getState($eventId);
    }

    // Post: Updates one History detail page state. //
    public function updateDetailPage(int $eventId, array $post, array $files): HistoryDetailPageState
    {
        return $this->detailPages->update($eventId, $post, $files);
    }

    // Get: Loads the History event list. //
    public function getEvents(): array
    {
        return $this->events->getEvents();
    }

    // Get: Loads the History create-event state. //
    public function getCreateEventState(): AdminEventFormState
    {
        return $this->events->getCreateState();
    }

    // Post: Loads the submitted History create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedCreateState($post, $files);
    }

    // Get: Loads one History edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState
    {
        return $this->events->getEditState($eventId);
    }

    // Post: Loads the submitted History edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedEditState($eventId, $post, $files);
    }

    // Post: Stores one History event. //
    public function createEvent(AdminEventFormState $state, int $userId): int
    {
        return $this->events->create($state, $userId);
    }

    // Post: Updates one History event. //
    public function updateEvent(AdminEventFormState $state): bool
    {
        return $this->events->update($state);
    }

    // Post: Deletes one History event. //
    public function deleteEvent(int $eventId): void
    {
        $this->events->delete($eventId);
    }

    // Loads the stored History landing sections by type. //
    private function loadLandingSections(int $pageId): array
    {
        $items = [];
        foreach ($this->pageSectionRepository->findPageSectionsByPageId($pageId) as $section) {
            $items[$section->sectionType] = $section;
        }
        return $items;
    }

    // Loads the History landing page row. //
    private function loadLandingPage(): Page
    {
        $page = $this->pageRepository->findStandaloneByDefinitionCode(self::LANDING_CODE);
        if ($page !== null) {
            return $page;
        }
        throw new NotFoundException('The selected page could not be found.');
    }

    // Stores one uploaded History image path safely. //
    private function storePath(string $value, mixed $file): ?string
    {
        if ($file?->isUploaded() === true) {
            return $this->uploads->storeUploadedFile($file);
        }
        return $this->nullable($value);
    }

    // Stores the updated History landing sections. //
    private function saveSections(array $sections): void
    {
        foreach ($sections as $section) {
            $this->pageSectionRepository->updatePageSection($section);
        }
    }

    // Converts one form value into a nullable DB string. //
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}

