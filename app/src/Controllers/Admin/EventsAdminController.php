<?php

namespace App\Controllers\Admin;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Framework\Controller;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\Cms\CmsEventEditorState;
use App\Services\Cms\Event\CmsEventService;
use App\Services\Cms\Event\ICmsEventService;
use App\ViewModels\Admin\Events\EventFormViewModel;
use App\ViewModels\Admin\Events\EventIndexViewModel;

final class EventsAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(CmsEventService::createDefault());
    }

    public function __construct(private ICmsEventService $cmsEventService) {}

    // GET: Loads the shared admin event overview page with the event list and filter options.
    public function showEvents(): void
    {
        $this->requireAdmin();
        $selectedEventTypeId = trim((string) ($_GET['event_type_id'] ?? ''));
        $managedEvents = $this->cmsEventService->getManagedEvents();
        $eventTypes = $this->cmsEventService->getEventFormOptions()->eventTypes;
        $viewModel = EventIndexViewModel::fromManagedEvents($managedEvents, $eventTypes, $selectedEventTypeId);
        $this->view('admin/events/index', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // GET: Loads the create-event form with the initial typed editor state.
    public function showCreateEventForm(): void
    {
        $this->requireAdmin();

        try {
            $this->renderForm($this->cmsEventService->getCreateFormState($this->requestedEventTypeId()));
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // POST: Validates and stores one new event together with its related CMS data.
    public function storeEvent(): void
    {
        $this->requireAdmin();
        $this->saveSubmittedState(
            fn(): CmsEventEditorState => $this->cmsEventService->getSubmittedCreateFormState($_POST, $_FILES),
            fn(CmsEventEditorState $state): int => $this->cmsEventService->createEvent($state, $this->sessionUserId()),
            '/admin/events',
            'Event created successfully.',
        );
    }

    // GET: Loads one existing event into the edit form.
    public function editEvent(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->renderForm($this->cmsEventService->getEditFormState((int) ($vars['id'] ?? 0)));
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // POST: Validates and updates one existing event together with its related CMS data.
    public function updateEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);
        $this->saveSubmittedState(
            fn(): CmsEventEditorState => $this->cmsEventService->getSubmittedEditFormState($eventId, $_POST, $_FILES),
            fn(CmsEventEditorState $state): bool => $this->cmsEventService->updateEvent($state),
            '/admin/events',
            'Event updated successfully.',
        );
    }

    // POST: Deletes one existing event and its linked CMS records after CSRF validation.
    public function deleteEvent(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->cmsEventService->deleteEvent((int) ($vars['id'] ?? 0));
            $this->ok('/admin/events', 'Event deleted successfully.');
        } catch (NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // Post: handles one submitted event form by validating, saving, or re-rendering the form with errors.
    private function saveSubmittedState(callable $stateLoader, callable $saveAction, string $redirect, string $successMessage): void
    {
        $state = null;

        try {
            $this->requireCsrfToken();
            $state = $stateLoader();

            if ($state->hasErrors()) {
                $this->renderForm($state);
                return;
            }

            $saveAction($state);
            $this->ok($redirect, $successMessage);
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->renderFailure($state, $exception->getMessage());
        }
    }

    // Get: renders the shared event form using the typed event form viewmodel.
    private function renderForm(CmsEventEditorState $state): void
    {
        $this->view('admin/events/edit', [
            'viewModel' => EventFormViewModel::fromFormState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Post: shows a save failure by redirecting when state is missing or re-rendering the form with a form-level error.
    private function renderFailure(?CmsEventEditorState $state, string $message): void
    {
        if ($state === null) {
            $this->fail('/admin/events', $message);
            return;
        }

        $this->error($message);
        $this->renderForm($state->withFormError($message));
    }

    // Get: resolves the optional event type id from the create-event query string.
    private function requestedEventTypeId(): ?int
    {
        return isset($_GET['event_type_id']) && ctype_digit((string) $_GET['event_type_id'])
            ? (int) $_GET['event_type_id']
            : null;
    }
}
