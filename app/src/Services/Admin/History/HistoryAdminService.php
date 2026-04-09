<?php

namespace App\Services\Admin\History;

use App\Enum\EventType;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Content\EditableSectionInput;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\History\HistoryDetailPageState;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Support\AdminSectionUpdater;
use App\Services\Admin\Support\AdminUploadStorage;
use App\Services\Admin\Support\EventCrudWorkflow;

final class HistoryAdminService implements IHistoryAdminService
{
    private const LANDING_CODE = 'landing-history';
    public static function createDefault(): self
    {
        return new self(new PageRepository(), new PageSectionRepository(), new AdminSectionUpdater(new AdminUploadStorage()), EventCrudWorkflow::createDefault(EventType::History), HistoryDetailPageService::createDefault());
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private AdminSectionUpdater $sectionUpdater,
        private EventCrudWorkflow $events,
        private IHistoryDetailPageService $detailPages,
    ) {}

    // Get: Loads the History landing page state. //
    public function getPageState(): EditablePageState
    {
        return $this->buildEditablePageState($this->loadLandingPage());
    }

    // Post: Updates the History landing page state. //
    public function updatePage(array $post, array $files): EditablePageState
    {
        $this->updateLandingSections((int) $this->loadLandingPage()->id, $post['sections'] ?? [], $files['sections'] ?? null);
        return $this->getPageState();
    }

    // Get: Loads one History detail page state. //
    public function getDetailPageState(int $eventId): HistoryDetailPageState
    {
        return $this->detailPages->getState($eventId);
    }

    // Post: Updates one History detail page state. //
    public function updateDetailPage(int $eventId, array $post, array $files): HistoryDetailPageState
    {
        return $this->detailPages->update($eventId, $post);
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

    // Builds one editable page state. //
    private function buildEditablePageState(Page $page): EditablePageState
    {
        return new EditablePageState($page, $this->mapSectionsToEditableInputs((int) $page->id));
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

    // Loads the editable page sections. //
    private function mapSectionsToEditableInputs(int $pageId): array
    {
        return array_map(static fn(PageSection $section): EditableSectionInput => EditableSectionInput::fromSection($section), $this->loadStoredSections($pageId));
    }

    // Saves one fixed History section set. //
    private function updateLandingSections(int $pageId, mixed $sections, mixed $uploads): void
    {
        $stored = $this->loadStoredSections($pageId);
        $this->sectionUpdater->syncSubmittedSections($stored, $this->sectionUpdater->mapSubmittedSections($sections, $uploads));
        $this->persistUpdatedSections($stored);
    }

    // Loads the stored page sections. //
    private function loadStoredSections(int $pageId): array
    {
        return $this->pageSectionRepository->findByPageId($pageId);
    }

    // Stores the synced page sections. //
    private function persistUpdatedSections(array $sections): void
    {
        array_walk($sections, fn(PageSection $section): bool => $this->pageSectionRepository->update($section));
    }
}
