<?php

namespace App\Controllers\Admin;

use App\Exceptions\CmsEventException;
use App\Exceptions\CmsPageException;
use App\Framework\Controller;
use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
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

    // Creates the default controller instance.
    public static function createDefault(): self
    {
        return new self(new CmsEventService());
    }

    // Loads the shared admin event library.
    public function index(): void
    {
        $this->requireAdmin();
        $selectedEventTypeId = trim((string) ($_GET['event_type_id'] ?? ''));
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
    }

    // Loads the shared create-event screen.
    public function create(): void
    {
        $this->requireAdmin();
        $requestedEventTypeId = isset($_GET['event_type_id']) && ctype_digit((string) $_GET['event_type_id'])
            ? (int) $_GET['event_type_id']
            : null;

        try {
            $this->renderCreateForm(
                $this->cmsEventService->buildEmptyEventFormInput($requestedEventTypeId),
                CmsEventFormErrors::empty(),
                $this->cmsEventService->buildDetailBlocksForCreate($requestedEventTypeId),
            );
        } catch (CmsEventException|CmsPageException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // Stores one new shared event and its linked detail page.
    public function store(): void
    {
        $this->requireAdmin();
        $input = $this->cmsEventService->buildEventFormInputFromRequest($_POST, $_FILES);
        $detailBlocks = [];

        try {
            $this->requireCsrfToken();
            $detailBlocks = $this->cmsEventService->buildSubmittedDetailBlocksForCreate($input, $_POST, $_FILES);
            $errors = $this->cmsEventService->validateEventFormInput($input);

            if ($errors->hasAny() || $this->cmsEventService->detailBlocksHaveErrors($detailBlocks)) {
                $this->renderCreateForm($input, $errors, $detailBlocks);
                return;
            }

            $this->cmsEventService->createEventFromInput($input, $this->sessionUserId(), $detailBlocks);
            $this->ok('/admin/events', 'Event created successfully.');
        } catch (CmsEventException|CmsPageException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsEventFormErrors(form: $exception->getMessage()), $detailBlocks);
        }
    }

    // Loads one shared event into the edit form.
    public function edit(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $event = $this->cmsEventService->getEventById($id);

            if ($event === null) {
                $this->fail('/admin/events', 'Event not found.');
                return;
            }

            $this->renderEditForm(
                $id,
                $this->cmsEventService->buildEventFormInputFromEvent($event),
                CmsEventFormErrors::empty(),
                $this->cmsEventService->buildDetailBlocksFromEvent($event),
            );
        } catch (CmsEventException|CmsPageException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // Updates one shared event and its linked detail page.
    public function update(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);
        $input = $this->cmsEventService->buildEventFormInputFromRequest($_POST, $_FILES);
        $detailBlocks = [];

        try {
            $this->requireCsrfToken();
            $detailBlocks = $this->cmsEventService->buildSubmittedDetailBlocksFromEvent($id, $_POST, $_FILES);
            $errors = $this->cmsEventService->validateEventFormInput($input, $id);

            if ($errors->hasAny() || $this->cmsEventService->detailBlocksHaveErrors($detailBlocks)) {
                $this->renderEditForm($id, $input, $errors, $detailBlocks);
                return;
            }

            $this->cmsEventService->updateEventFromInput($id, $input, $detailBlocks);
            $this->ok('/admin/events', 'Event updated successfully.');
        } catch (CmsEventException|CmsPageException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsEventFormErrors(form: $exception->getMessage()), $detailBlocks);
        }
    }

    // Deletes one shared event and its linked CMS data.
    public function delete(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsEventService->deleteEvent($id);
            $this->ok('/admin/events', 'Event deleted successfully.');
        } catch (CmsEventException $exception) {
            $this->fail('/admin/events', $exception->getMessage());
        }
    }

    // Renders the create-event screen with the typed event form viewmodel.
    private function renderCreateForm(CmsEventFormInput $input, CmsEventFormErrors $errors, array $detailBlocks): void
    {
        $viewModel = EventFormViewModel::forCreate(
            input: $input,
            options: $this->cmsEventService->getEventFormOptions(),
            errors: $errors,
            detailBlocks: $detailBlocks,
        );

        $this->view('admin/events/create', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-event screen with the typed event form viewmodel.
    private function renderEditForm(int $id, CmsEventFormInput $input, CmsEventFormErrors $errors, array $detailBlocks): void
    {
        $viewModel = EventFormViewModel::forEdit(
            id: $id,
            input: $input,
            options: $this->cmsEventService->getEventFormOptions(),
            errors: $errors,
            detailBlocks: $detailBlocks,
        );

        $this->view('admin/events/edit', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}




