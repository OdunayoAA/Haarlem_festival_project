<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Services\Cms\CmsEventService;
use App\Services\Cms\ICmsEventService;
use App\ViewModels\Admin\AdminSelectOptionViewModel;
use App\ViewModels\Admin\Events\EventFormViewModel;
use App\ViewModels\Admin\Events\EventIndexViewModel;
use App\ViewModels\Admin\Events\EventListItemViewModel;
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
            $items = array_map(
                static fn($managedEvent): EventListItemViewModel => EventListItemViewModel::fromManagedEvent($managedEvent),
                $managedEvents
            );

            if ($selectedEventTypeId !== '') {
                $items = array_values(array_filter(
                    $items,
                    static fn(EventListItemViewModel $item): bool => (string) self::resolveEventTypeIdForItem($managedEvents, $item->id) === $selectedEventTypeId
                ));
            }

            $viewModel = new EventIndexViewModel(
                items: $items,
                eventTypeOptions: $this->buildEventTypeOptions($options->eventTypes, $selectedEventTypeId),
                selectedEventTypeId: $selectedEventTypeId,
                totalEvents: count($items),
                eventsWithPages: count(array_filter($items, static fn(EventListItemViewModel $item): bool => $item->hasDetailPage)),
            );

            $this->view('admin/events/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/events/index', [
                'viewModel' => new EventIndexViewModel(
                    items: [],
                    eventTypeOptions: [new AdminSelectOptionViewModel('', 'All event types', true)],
                    selectedEventTypeId: $selectedEventTypeId,
                    totalEvents: 0,
                    eventsWithPages: 0,
                ),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // Loads the shared create-event screen.
    public function create(): void
    {
        $this->requireRole('admin');
        $this->renderCreateForm(CmsEventFormInput::empty(), CmsEventFormErrors::empty());
    }

    // Stores one new shared event and its linked detail page.
    public function store(): void
    {
        $this->requireRole('admin');
        $input = CmsEventFormInput::fromRequest($_POST, $_FILES);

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
        $input = CmsEventFormInput::fromRequest($_POST, $_FILES);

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

    /**
     * @param \App\Models\EventType[] $eventTypes
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed event type filter for the event library.
    private function buildEventTypeOptions(array $eventTypes, string $selectedEventTypeId): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'All event types', $selectedEventTypeId === ''),
        ];

        foreach ($eventTypes as $eventType) {
            $options[] = new AdminSelectOptionViewModel(
                value: (string) ($eventType->id ?? 0),
                label: $eventType->name,
                selected: $selectedEventTypeId === (string) ($eventType->id ?? 0),
            );
        }

        return $options;
    }

    /**
     * @param \App\Models\Cms\CmsManagedEvent[] $managedEvents
     */
    // Resolves the event type id for one event list item.
    private static function resolveEventTypeIdForItem(array $managedEvents, int $eventId): ?int
    {
        foreach ($managedEvents as $managedEvent) {
            if (($managedEvent->event->id ?? 0) === $eventId) {
                return $managedEvent->event->event_type_id;
            }
        }

        return null;
    }
}
