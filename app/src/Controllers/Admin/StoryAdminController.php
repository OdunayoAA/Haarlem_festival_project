<?php

namespace App\Controllers\Admin;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Controller;
use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Story\StoryDetailPageState;
use App\Models\Admin\Story\StoryEventFormState;
use App\Services\Admin\Story\IStoryAdminService;
use App\Services\Admin\Story\StoryAdminService;
use App\ViewModels\Admin\Events\EventIndexViewModel;
use App\ViewModels\Admin\Story\StoryAdminViewModel;
use App\ViewModels\Admin\Story\StoryDetailPageAdminViewModel;
use App\ViewModels\Admin\Story\StoryEventFormViewModel;

final class StoryAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(StoryAdminService::createDefault());
    }

    public function __construct(private IStoryAdminService $service) {}

    // Get: Loads the fixed Story landing editor. //
    public function showLandingPageEditor(): void
    {
        $this->requireAdmin();

        try {
            $this->renderState($this->service->getLandingPageState());
        } catch (NotFoundException | ConflictException $exception) {
            $this->fail('/admin/cms', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Story landing sections. //
    public function saveLandingPage(): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->service->updateLandingPage($_POST, $_FILES);
            $this->ok('/admin/story', 'Story landing page updated successfully.');
        } catch (ValidationException | NotFoundException | ConflictException | ForbiddenException $exception) {
            $state = $this->service->getLandingPageState()->withFormError($exception->getMessage());
            $this->renderState($state);
        }
    }

    // Loads the fixed Story landing editor view. //
    private function renderState(EditablePageState $state): void
    {
        $this->view('admin/content/edit', [
            'viewModel' => StoryAdminViewModel::fromState($state, 'Edit Story Landing Page', '/admin/story', '/admin/cms', 'Back to Dashboard'),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the fixed Story event detail editor. //
    public function showEventDetailPageEditor(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);

        try {
            $this->renderEventState($this->service->getEventDetailPageState($eventId));
        } catch (NotFoundException | ConflictException $exception) {
            $this->fail('/admin/story/events', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Story event detail sections. //
    public function saveEventDetailPage(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->service->updateEventDetailPage($eventId, $_POST, $_FILES);
            $this->ok('/admin/story/events/' . $eventId . '/page', 'Story detail page updated successfully.');
        } catch (ValidationException | NotFoundException | ConflictException | ForbiddenException $exception) {
            $state = $this->service->getEventDetailPageState($eventId)->withFormError($exception->getMessage());
            $this->renderEventState($state);
        }
    }

    // Loads the fixed Story event detail editor view. //
    private function renderEventState(StoryDetailPageState $state): void
    {
        $this->view('admin/story/detail', [
            'viewModel' => StoryDetailPageAdminViewModel::fromState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the Story event library. //
    public function showEventList(): void
    {
        $this->requireAdmin();
        $this->view('admin/events/index', ['viewModel' => EventIndexViewModel::fromSummaries($this->service->listStoryEvents(), EventType::Stories), 'csrfToken' => $this->csrfToken()]);
    }

    // Get: Loads the Story create-event form. //
    public function showCreateEventEditor(): void
    {
        $this->requireAdmin();
        $this->renderEventForm($this->service->getCreateEventFormState());
    }

    // Post: Stores one new Story event. //
    public function createEvent(): void
    {
        $this->requireAdmin();
        try {
            $this->requireCsrfToken();
            $state = $this->service->buildCreateEventFormStateFromRequest($_POST, $_FILES);
            if ($state->errors->hasAny()) {
                $this->renderEventForm($state);
                return;
            }
            $this->service->createStoryEvent($state, $this->sessionUserId());
            $this->ok('/admin/story/events', 'Story event created successfully.');
        } catch (ConflictException | NotFoundException | ForbiddenException $exception) {
            $this->renderEventForm(($state ?? $this->service->getCreateEventFormState())->withFormError($exception->getMessage()));
        }
    }

    // Get: Loads one Story event into the edit form. //
    public function showEditEventEditor(array $vars = []): void
    {
        $this->requireAdmin();
        $this->renderEventForm($this->service->getEditEventFormState((int) ($vars['id'] ?? 0)));
    }

    // Post: Updates one Story event. //
    public function saveEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);
        try {
            $this->requireCsrfToken();
            $state = $this->service->buildEditEventFormStateFromRequest($eventId, $_POST, $_FILES);
            if ($state->errors->hasAny()) {
                $this->renderEventForm($state);
                return;
            }
            $this->service->updateStoryEvent($state);
            $this->ok('/admin/story/events', 'Story event updated successfully.');
        } catch (ConflictException | NotFoundException | ForbiddenException $exception) {
            $this->renderEventForm(($state ?? $this->service->getEditEventFormState($eventId))->withFormError($exception->getMessage()));
        }
    }

    // Post: Deletes one Story event. //
    public function removeEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $this->requireCsrfToken();
        $this->service->deleteStoryEvent((int) ($vars['id'] ?? 0));
        $this->ok('/admin/story/events', 'Story event deleted successfully.');
    }

    // Loads the Story event form view. //
    private function renderEventForm(StoryEventFormState $state): void
    {
        $this->view('admin/story/event_edit', ['viewModel' => StoryEventFormViewModel::fromState($state), 'csrfToken' => $this->csrfToken()]);
    }
}