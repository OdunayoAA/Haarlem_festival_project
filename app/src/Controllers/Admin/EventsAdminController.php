<?php

namespace App\Controllers\Admin;

use App\Exceptions\CmsEventException;
use App\Exceptions\CmsPageException;
use App\Framework\Controller;
use App\Models\Cms\CmsEventEditorState;
use App\Services\Cms\Event\CmsEventService;
use App\Services\Cms\Event\ICmsEventService;
use App\ViewModels\Admin\Events\EventFormViewModel;
use App\ViewModels\Admin\Events\EventIndexViewModel;

final class EventsAdminController extends Controller
{
    public function __construct(private ?ICmsEventService $cmsEventService = null)
    {
        $this->cmsEventService = $this->cmsEventService ?? new CmsEventService();
    }

    // Loads the shared admin event library.
    public function index(): void
    {
        $this->requireAdmin();
        $selectedEventTypeId = trim((string) ($_GET['event_type_id'] ?? ''));
        $managedEvents = $this->cmsEventService->getManagedEvents();
        $eventTypes = $this->cmsEventService->getEventFormOptions()->eventTypes;
        $viewModel = EventIndexViewModel::fromManagedEvents($managedEvents, $eventTypes, $selectedEventTypeId);
        $this->view('admin/events/index', 
        ['viewModel' => $viewModel, 'csrfToken' => $this->csrfToken()]);
    }

    // Loads the shared create-event screen.
    public function create(): void
    {
        $this->requireAdmin();

        try {
            $this->renderForm($this->cmsEventService->getCreateEditorState($this->requestedEventTypeId()));
        } catch (CmsEventException|CmsPageException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // Stores one new shared event and its linked detail page.
    public function store(): void
    {
        $this->requireAdmin();
        $this->saveSubmittedState(
            fn(): CmsEventEditorState => $this->cmsEventService->getSubmittedCreateEditorState($_POST, $_FILES),
            fn(CmsEventEditorState $state): int => $this->cmsEventService->createEvent($state, $this->sessionUserId()),
            '/admin/events',
            'Event created successfully.',
        );
    }

    // Loads one shared event into the edit form.
    public function edit(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->renderForm($this->cmsEventService->getEditEditorState((int) ($vars['id'] ?? 0)));
        } catch (CmsEventException|CmsPageException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // Updates one shared event and its linked detail page.
    public function update(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);
        $this->saveSubmittedState(
            fn(): CmsEventEditorState => $this->cmsEventService->getSubmittedEditEditorState($eventId, $_POST, $_FILES),
            fn(CmsEventEditorState $state): bool => $this->cmsEventService->updateEvent($state),
            '/admin/events',
            'Event updated successfully.',
        );
    }

    // Deletes one shared event and its linked CMS data.
    public function delete(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->cmsEventService->deleteEvent((int) ($vars['id'] ?? 0));
            $this->ok('/admin/events', 'Event deleted successfully.');
        } catch (CmsEventException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // Handles one submitted event form with the shared CMS save flow.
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
        } catch (CmsEventException|CmsPageException $exception) {
            $this->renderFailure($state, $exception->getMessage());
        }
    }

    // Renders the shared event form screen with the typed event form viewmodel.
    private function renderForm(CmsEventEditorState $state): void
    {
        $this->view('admin/events/edit', [
            'viewModel' => EventFormViewModel::fromEditorState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Shows the save failure on the event form when a submitted state is available.
    private function renderFailure(?CmsEventEditorState $state, string $message): void
    {
        if ($state === null) {
            $this->fail('/admin/events', $message);
            return;
        }

        $this->error($message);
        $this->renderForm($state->withFormError($message));
    }

    // Resolves the requested event type from the create-event query string.
    private function requestedEventTypeId(): ?int
    {
        return isset($_GET['event_type_id']) && ctype_digit((string) $_GET['event_type_id'])
            ? (int) $_GET['event_type_id']
            : null;
    }
}