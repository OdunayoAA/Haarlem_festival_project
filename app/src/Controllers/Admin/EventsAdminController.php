<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Services\Cms\Event\CmsEventService;
use App\Services\Cms\Event\ICmsEventService;
use App\ViewModels\Admin\Events\EventFormViewModel;
use App\ViewModels\Admin\Events\EventIndexViewModel;
use RuntimeException;

final class EventsAdminController extends Controller
{
    public function __construct(private ?ICmsEventService $cmsEventService = null)
    {
        $this->cmsEventService = $this->cmsEventService ?? new CmsEventService();
    }

    // Creates the default controller instance.
    public static function createDefault(): self
    {
        return new self(new CmsEventService());
    }

    // Loads the shared admin event library.
    public function index(): void
    {
        $this->requireRole('admin');
        $selectedEventTypeId = trim((string) ($_GET['event_type_id'] ?? ''));

        try {
            $managedEvents = $this->cmsEventService->getManagedEvents();
            $options = $this->cmsEventService->getEventFormOptions();
            $viewModel = EventIndexViewModel::fromManagedEvents(
                managedEvents: $managedEvents,
                eventTypes: $options->eventTypes,
                selectedEventTypeId: $selectedEventTypeId,
            );

            $this->view('admin/events/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/events/index', [
                'viewModel' => EventIndexViewModel::empty($selectedEventTypeId),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // Loads the shared create-event screen.
    public function create(): void
    {
        $this->requireRole('admin');
        $requestedEventTypeId = isset($_GET['event_type_id']) && ctype_digit((string) $_GET['event_type_id'])
            ? (int) $_GET['event_type_id']
            : null;
        $this->renderCreateForm($this->cmsEventService->buildEmptyEventFormInput($requestedEventTypeId), CmsEventFormErrors::empty());
    }

    // Stores one new shared event and its linked detail page.
    public function store(): void
    {
        $this->requireRole('admin');
        $input = $this->cmsEventService->buildEventFormInputFromRequest($_POST, $_FILES);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsEventService->validateEventFormInput($input);

            if ($errors->hasAny()) {
                $this->renderCreateForm($input, $errors);
                return;
            }

            $this->cmsEventService->createEventFromInput($input, (int) ($_SESSION['user']['id'] ?? 1));
            $this->ok('/admin/events', 'Event created successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsEventFormErrors(form: $exception->getMessage()));
        }
    }

    // Loads one shared event into the edit form.
    public function edit(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $event = $this->cmsEventService->getEventById($id);

            if ($event === null) {
                $this->fail('/admin/events', 'Event not found.');
                return;
            }

            $this->renderEditForm($id, $this->cmsEventService->buildEventFormInputFromEvent($event), CmsEventFormErrors::empty());
        } catch (RuntimeException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // Updates one shared event and its linked detail page.
    public function update(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);
        $input = $this->cmsEventService->buildEventFormInputFromRequest($_POST, $_FILES);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsEventService->validateEventFormInput($input, $id);

            if ($errors->hasAny()) {
                $this->renderEditForm($id, $input, $errors);
                return;
            }

            $this->cmsEventService->updateEventFromInput($id, $input);
            $this->ok('/admin/events', 'Event updated successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsEventFormErrors(form: $exception->getMessage()));
        }
    }

    // Deletes one shared event and its linked CMS data.
    public function delete(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsEventService->deleteEvent($id);
            $this->ok('/admin/events', 'Event deleted successfully.');
        } catch (RuntimeException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // Renders the create-event screen with the typed event form viewmodel.
    private function renderCreateForm(CmsEventFormInput $input, CmsEventFormErrors $errors): void
    {
        $viewModel = EventFormViewModel::forCreate(
            input: $input,
            options: $this->cmsEventService->getEventFormOptions(),
            errors: $errors,
        );

        $this->view('admin/events/create', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-event screen with the typed event form viewmodel.
    private function renderEditForm(int $id, CmsEventFormInput $input, CmsEventFormErrors $errors): void
    {
        $viewModel = EventFormViewModel::forEdit(
            id: $id,
            input: $input,
            options: $this->cmsEventService->getEventFormOptions(),
            errors: $errors,
        );

        $this->view('admin/events/edit', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}



