<?php

namespace App\Services\Admin\Dance;

use App\Enum\EventType;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Artist\AdminArtistFormState;
use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Content\EditableSectionInput;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Support\AdminSectionUpdater;
use App\Services\Admin\Support\AdminUploadStorage;
use App\Services\Admin\Support\DanceArtistCrudWorkflow;
use App\Services\Admin\Support\EventCrudWorkflow;

final class DanceAdminService implements IDanceAdminService
{
    private const LANDING_CODE = 'landing-dance';

    public static function createDefault(): self
    {
        return new self(new PageRepository(), new PageSectionRepository(), new AdminSectionUpdater(new AdminUploadStorage()), EventCrudWorkflow::createDefault(EventType::Dance), DanceArtistCrudWorkflow::createDefault(), DanceArtistPageService::createDefault());
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private AdminSectionUpdater $sectionUpdater,
        private EventCrudWorkflow $events,
        private DanceArtistCrudWorkflow $artists,
        private DanceArtistPageService $artistPages,
    ) {}

    // Get: Loads the Dance landing page state. //
    public function getPageState(): EditablePageState
    {
        return $this->buildEditablePageState($this->loadLandingPage());
    }

    // Post: Updates the Dance landing page state. //
    public function updatePage(array $post, array $files): EditablePageState
    {
        $this->updateLandingSections((int) $this->loadLandingPage()->id, $post['sections'] ?? [], $files['sections'] ?? null);
        return $this->getPageState();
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
    public function getArtistPageState(int $artistId): EditablePageState
    {
        return $this->artistPages->getState($artistId);
    }

    // Post: Updates one Dance artist detail page state. //
    public function updateArtistPage(int $artistId, array $post, array $files): EditablePageState
    {
        return $this->artistPages->update($artistId, $post, $files);
    }

    // Builds one editable page state. //
    private function buildEditablePageState(Page $page): EditablePageState
    {
        return new EditablePageState($page, $this->mapSectionsToEditableInputs((int) $page->id));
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

    // Loads the editable Dance page sections. //
    private function mapSectionsToEditableInputs(int $pageId): array
    {
        return array_map(static fn(PageSection $section): EditableSectionInput => EditableSectionInput::fromSection($section), $this->loadStoredSections($pageId));
    }

    // Saves one fixed Dance section set. //
    private function updateLandingSections(int $pageId, mixed $sections, mixed $uploads): void
    {
        $stored = $this->loadStoredSections($pageId);
        $this->sectionUpdater->syncSubmittedSections($stored, $this->sectionUpdater->mapSubmittedSections($sections, $uploads));
        $this->persistUpdatedSections($stored);
    }

    // Loads the stored Dance page sections. //
    private function loadStoredSections(int $pageId): array
    {
        return $this->pageSectionRepository->findByPageId($pageId);
    }

    // Stores the synced Dance page sections. //
    private function persistUpdatedSections(array $sections): void
    {
        array_walk($sections, fn(PageSection $section): bool => $this->pageSectionRepository->update($section));
    }
}
