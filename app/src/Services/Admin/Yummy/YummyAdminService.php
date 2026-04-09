<?php

namespace App\Services\Admin\Yummy;

use App\Enum\EventType;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\Yummy\YummyDetailPageState;
use App\Mappers\Yummy\YummyLandingRequestMapper;
use App\Mappers\Yummy\YummyLandingSectionMapper;
use App\Models\Admin\Yummy\YummyLandingPageState;
use App\Models\Database\Content\Page;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Event\EventCrudService;
use App\Services\Admin\Support\AdminUploadStorage;

final class YummyAdminService implements IYummyAdminService
{
    private const LANDING_CODE = 'landing-yummy';
    public static function createDefault(): self
    {
        $uploads = new AdminUploadStorage();
        return new self(
            new PageRepository(),
            new PageSectionRepository(),
            new YummyLandingSectionMapper(),
            new YummyLandingRequestMapper($uploads),
            $uploads,
            EventCrudService::createDefault(EventType::Yummy),
            YummyDetailPageService::createDefault(),
        );
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private YummyLandingSectionMapper $landingSections,
        private YummyLandingRequestMapper $landingRequests,
        private AdminUploadStorage $uploads,
        private EventCrudService $events,
        private IYummyDetailPageService $detailPages,
    ) {}

    // Get: Loads the Yummy landing page state. //
    public function getLandingPageState(): YummyLandingPageState
    {
        $page = $this->loadLandingPage();
        return new YummyLandingPageState(trim((string) ($page->title ?? '')), trim((string) ($page->slug ?? '')), $this->landingSections->toInput($this->loadLandingSections((int) $page->id)));
    }

    // Post: Updates the Yummy landing page state. //
    public function updateLandingPage(array $post, array $files): YummyLandingPageState
    {
        $page = $this->loadLandingPage();
        $sections = $this->loadLandingSections((int) $page->id);
        $stored = $this->landingSections->toInput($sections);
        $input = $this->landingRequests->fromRequest($post, $files, $stored);
        $this->landingSections->apply($sections, $input, fn(string $path, mixed $file): ?string => $this->storePath($path, $file));
        $this->saveSections($sections);
        return $this->getLandingPageState();
    }

    // Get: Loads one Yummy detail page state. //
    public function getDetailPageState(int $eventId): YummyDetailPageState
    {
        return $this->detailPages->getState($eventId);
    }

    // Post: Updates one Yummy detail page state. //
    public function updateDetailPage(int $eventId, array $post, array $files): YummyDetailPageState
    {
        return $this->detailPages->update($eventId, $post);
    }

    // Get: Loads the Yummy event list. //
    public function getEvents(): array
    {
        return $this->events->getEvents();
    }

    // Get: Loads the Yummy create-event state. //
    public function getCreateEventState(): AdminEventFormState
    {
        return $this->events->getCreateState();
    }

    // Post: Loads the submitted Yummy create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedCreateState($post, $files);
    }

    // Get: Loads one Yummy edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState
    {
        return $this->events->getEditState($eventId);
    }

    // Post: Loads the submitted Yummy edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedEditState($eventId, $post, $files);
    }

    // Post: Stores one Yummy event. //
    public function createEvent(AdminEventFormState $state, int $userId): int
    {
        return $this->events->create($state, $userId);
    }

    // Post: Updates one Yummy event. //
    public function updateEvent(AdminEventFormState $state): bool
    {
        return $this->events->update($state);
    }

    // Post: Deletes one Yummy event. //
    public function deleteEvent(int $eventId): void
    {
        $this->events->delete($eventId);
    }

    // Loads the stored Yummy landing sections. //
    private function loadLandingSections(int $pageId): array
    {
        $items = ['how_it_works' => []];
        foreach ($this->pageSectionRepository->findPageSectionsByPageId($pageId) as $section) {
            if ($section->sectionType === 'how_it_works') {
                $items['how_it_works'][] = $section;
                continue;
            }
            $items[$section->sectionType] = $section;
        }
        return $items;
    }

    // Loads the Yummy landing page row. //
    private function loadLandingPage(): Page
    {
        $page = $this->pageRepository->findStandaloneByDefinitionCode(self::LANDING_CODE);
        if ($page !== null) {
            return $page;
        }
        throw new NotFoundException('The selected page could not be found.');
    }

    // Stores one uploaded Yummy image path safely. //
    private function storePath(string $value, mixed $file): ?string
    {
        if ($file?->isUploaded() === true) {
            return $this->uploads->storeUploadedFile($file);
        }
        return $this->nullable($value);
    }

    // Stores the updated Yummy landing sections. //
    private function saveSections(array $sections): void
    {
        foreach ($sections as $section) {
            if (is_array($section)) {
                foreach ($section as $item) {
                    $this->pageSectionRepository->updatePageSection($item);
                }
                continue;
            }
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

