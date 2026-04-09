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
use App\Models\Admin\Jazz\JazzDetailPageState;
use App\Services\Admin\Jazz\IJazzAdminService;
use App\Services\Admin\Jazz\JazzAdminService;
use App\ViewModels\Admin\Events\EventFormViewModel;
use App\ViewModels\Admin\Events\EventIndexViewModel;
use App\ViewModels\Admin\Jazz\JazzAdminViewModel;
use App\ViewModels\Admin\Jazz\JazzDetailPageAdminViewModel;

final class JazzAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(JazzAdminService::createDefault());
    }

    public function __construct(private IJazzAdminService $service) {}

    // Get: Loads the fixed Jazz landing editor. //
    public function edit(): void
    {
        $this->requireAdmin();

        try {
            $this->renderState($this->service->getPageState());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/cms', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Jazz landing sections. //
    public function update(): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->service->updatePage($_POST, $_FILES);
            $this->ok('/admin/jazz', 'Jazz landing page updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getPageState()->withFormError($exception->getMessage());
            $this->renderState($state);
        }
    }

    // Loads the fixed Jazz landing editor view. //
    private function renderState(EditablePageState $state): void
    {
        $this->view('admin/content/edit', [
            'viewModel' => JazzAdminViewModel::fromState($state, 'Edit Jazz Landing Page', '/admin/jazz', '/admin/cms', 'Back to Dashboard'),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the fixed Jazz event detail editor. //
    public function editEventPage(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);

        try {
            $this->renderEventState($this->service->getDetailPageState($eventId), $eventId);
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/jazz/events', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Jazz event detail sections. //
    public function updateEventPage(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->service->updateDetailPage($eventId, $_POST, $_FILES);
            $this->ok('/admin/jazz/events/' . $eventId . '/page', 'Jazz detail page updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getDetailPageState($eventId)->withFormError($exception->getMessage());
            $this->renderEventState($state, $eventId);
        }
    }

    // Loads the fixed Jazz event detail editor view. //
    private function renderEventState(JazzDetailPageState $state, int $eventId): void
    {
        $this->view('admin/jazz/detail', [
            'viewModel' => JazzDetailPageAdminViewModel::fromState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the Jazz event library. //
    public function showEvents(): void
    {
        $this->requireAdmin();
        $this->view('admin/events/index', ['viewModel' => EventIndexViewModel::fromSummaries($this->service->getEvents(), EventType::Jazz), 'csrfToken' => $this->csrfToken()]);
    }

    // Get: Loads the Jazz create-event form. //
    public function showCreateEventForm(): void
    {
        $this->requireAdmin();
        $this->renderEventForm($this->service->getCreateEventState());
    }

    // Post: Stores one new Jazz event. //
    public function storeEvent(): void
    {
        $this->requireAdmin();
        $this->saveEvent(fn(): AdminEventFormState => $this->service->getSubmittedCreateEventState($_POST, $_FILES), fn(AdminEventFormState $state): int => $this->service->createEvent($state, $this->sessionUserId()), '/admin/jazz/events', 'Jazz event created successfully.');
    }

    // Get: Loads one Jazz event into the edit form. //
    public function editEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $this->renderEventForm($this->service->getEditEventState((int) ($vars['id'] ?? 0)));
    }

    // Post: Updates one Jazz event. //
    public function updateEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);
        $this->saveEvent(fn(): AdminEventFormState => $this->service->getSubmittedEditEventState($eventId, $_POST, $_FILES), fn(AdminEventFormState $state): bool => $this->service->updateEvent($state), '/admin/jazz/events', 'Jazz event updated successfully.');
    }

    // Post: Deletes one Jazz event. //
    public function deleteEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $this->requireCsrfToken();
        $this->service->deleteEvent((int) ($vars['id'] ?? 0));
        $this->ok('/admin/jazz/events', 'Jazz event deleted successfully.');
    }

    // Loads the Jazz event form view. //
    private function renderEventForm(AdminEventFormState $state): void
    {
        $this->view('admin/events/edit', ['viewModel' => EventFormViewModel::fromFormState($state), 'csrfToken' => $this->csrfToken()]);
    }

    // Saves one submitted Jazz event form or re-renders it with errors. //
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
