<?php

namespace App\Controllers\Admin;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Controller;
use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\Story\StoryDetailPageState;
use App\Services\Admin\Story\IStoryAdminService;
use App\Services\Admin\Story\StoryAdminService;
use App\ViewModels\Admin\Events\EventFormViewModel;
use App\ViewModels\Admin\Events\EventIndexViewModel;
use App\ViewModels\Admin\Story\StoryAdminViewModel;
use App\ViewModels\Admin\Story\StoryDetailPageAdminViewModel;

final class StoryAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(StoryAdminService::createDefault());
    }

    public function __construct(private IStoryAdminService $service) {}

    // Get: Loads the fixed Story landing editor. //
    public function edit(): void
    {
        $this->requireAdmin();

        try {
            $this->renderState($this->service->getPageState());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/cms', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Story landing sections. //
    public function update(): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->service->updatePage($_POST, $_FILES);
            $this->ok('/admin/story', 'Story landing page updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getPageState()->withFormError($exception->getMessage());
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
    public function editEventPage(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);

        try {
            $this->renderEventState($this->service->getDetailPageState($eventId));
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/story/events', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Story event detail sections. //
    public function updateEventPage(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->service->updateDetailPage($eventId, $_POST, $_FILES);
            $this->ok('/admin/story/events/' . $eventId . '/page', 'Story detail page updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getDetailPageState($eventId)->withFormError($exception->getMessage());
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
    public function showEvents(): void
    {
        $this->requireAdmin();
        $this->view('admin/events/index', ['viewModel' => EventIndexViewModel::fromSummaries($this->service->getEvents(), EventType::Stories), 'csrfToken' => $this->csrfToken()]);
    }

    // Get: Loads the Story create-event form. //
    public function showCreateEventForm(): void
    {
        $this->requireAdmin();
        $this->renderEventForm($this->service->getCreateEventState());
    }

    // Post: Stores one new Story event. //
    public function storeEvent(): void
    {
        $this->requireAdmin();
        $this->saveEvent(fn(): AdminEventFormState => $this->service->getSubmittedCreateEventState($_POST, $_FILES), fn(AdminEventFormState $state): int => $this->service->createEvent($state, $this->sessionUserId()), '/admin/story/events', 'Story event created successfully.');
    }

    // Get: Loads one Story event into the edit form. //
    public function editEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $this->renderEventForm($this->service->getEditEventState((int) ($vars['id'] ?? 0)));
    }

    // Post: Updates one Story event. //
    public function updateEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);
        $this->saveEvent(fn(): AdminEventFormState => $this->service->getSubmittedEditEventState($eventId, $_POST, $_FILES), fn(AdminEventFormState $state): bool => $this->service->updateEvent($state), '/admin/story/events', 'Story event updated successfully.');
    }

    // Post: Deletes one Story event. //
    public function deleteEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $this->requireCsrfToken();
        $this->service->deleteEvent((int) ($vars['id'] ?? 0));
        $this->ok('/admin/story/events', 'Story event deleted successfully.');
    }

    // Loads the Story event form view. //
    private function renderEventForm(AdminEventFormState $state): void
    {
        $this->view('admin/events/edit', ['viewModel' => EventFormViewModel::fromFormState($state), 'csrfToken' => $this->csrfToken()]);
    }

    // Saves one submitted Story event form or re-renders it with errors. //
    private function saveEvent(callable $stateLoader, callable $saveAction, string $redirect, string $successMessage): void
    {
        try {
            $this->requireCsrfToken();
            $state = $stateLoader();
            if ($state->errors->hasAny()) { $this->renderEventForm($state); return; }
            $saveAction($state);
            $this->ok($redirect, $successMessage);
        } catch (ConflictException|NotFoundException|ForbiddenException $exception) {
            $this->renderEventForm(($state ?? $this->service->getCreateEventState())->withFormError($exception->getMessage()));
        }
    }
}
