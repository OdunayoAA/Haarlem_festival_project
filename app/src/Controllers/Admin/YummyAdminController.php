<?php

namespace App\Controllers\Admin;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Controller;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\Yummy\YummyDetailPageState;
use App\Models\Admin\Yummy\YummyLandingPageState;
use App\Services\Admin\Yummy\IYummyAdminService;
use App\Services\Admin\Yummy\YummyAdminService;
use App\ViewModels\Admin\Events\EventFormViewModel;
use App\ViewModels\Admin\Events\EventIndexViewModel;
use App\ViewModels\Admin\Yummy\YummyDetailPageAdminViewModel;
use App\ViewModels\Admin\Yummy\YummyLandingPageAdminViewModel;

final class YummyAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(YummyAdminService::createDefault());
    }

    public function __construct(private IYummyAdminService $service) {}

    // Get: Loads the fixed Yummy landing editor. //
    public function showLandingPageEditor(): void
    {
        $this->requireAdmin();

        try {
            $this->renderLandingPageEditor($this->service->getLandingPageState());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/cms', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Yummy landing sections. //
    public function saveLandingPageChanges(): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->service->updateLandingPage($_POST, $_FILES);
            $this->ok('/admin/yummy', 'Yummy landing page updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getLandingPageState()->withFormError($exception->getMessage());
            $this->renderLandingPageEditor($state);
        }
    }

    // Loads the fixed Yummy landing editor view. //
    private function renderLandingPageEditor(YummyLandingPageState $state): void
    {
        $this->view('admin/yummy/landing', [
            'viewModel' => YummyLandingPageAdminViewModel::fromState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the fixed Yummy event detail editor. //
    public function showEventDetailPageEditor(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);

        try {
            $this->renderEventDetailPageEditor($this->service->getDetailPageState($eventId), $eventId);
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/yummy/events', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Yummy event detail sections. //
    public function saveEventDetailPageChanges(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->service->updateDetailPage($eventId, $_POST, $_FILES);
            $this->ok('/admin/yummy/events/' . $eventId . '/page', 'Yummy detail page updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getDetailPageState($eventId)->withFormError($exception->getMessage());
            $this->renderEventDetailPageEditor($state, $eventId);
        }
    }

    // Loads the fixed Yummy event detail editor view. //
    private function renderEventDetailPageEditor(YummyDetailPageState $state, int $eventId): void
    {
        $this->view('admin/yummy/detail', [
            'viewModel' => YummyDetailPageAdminViewModel::fromState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the Yummy event library. //
    public function showEventList(): void
    {
        $this->requireAdmin();
        $this->view('admin/events/index', ['viewModel' => EventIndexViewModel::fromSummaries($this->service->getEvents(), EventType::Yummy), 'csrfToken' => $this->csrfToken()]);
    }

    // Get: Loads the Yummy create-event form. //
    public function showCreateEventEditor(): void
    {
        $this->requireAdmin();
        $this->renderEventEditor($this->service->getCreateEventState());
    }

    // Post: Stores one new Yummy event. //
    public function createEventFromForm(): void
    {
        $this->requireAdmin();
        $this->persistEventForm(fn(): AdminEventFormState => $this->service->getSubmittedCreateEventState($_POST, $_FILES), fn(AdminEventFormState $state): int => $this->service->createEvent($state, $this->sessionUserId()), '/admin/yummy/events', 'Yummy event created successfully.');
    }

    // Get: Loads one Yummy event into the edit form. //
    public function showEditEventEditor(array $vars = []): void
    {
        $this->requireAdmin();
        $this->renderEventEditor($this->service->getEditEventState((int) ($vars['id'] ?? 0)));
    }

    // Post: Updates one Yummy event. //
    public function saveEventChanges(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);
        $this->persistEventForm(fn(): AdminEventFormState => $this->service->getSubmittedEditEventState($eventId, $_POST, $_FILES), fn(AdminEventFormState $state): bool => $this->service->updateEvent($state), '/admin/yummy/events', 'Yummy event updated successfully.');
    }

    // Post: Deletes one Yummy event. //
    public function removeEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $this->requireCsrfToken();
        $this->service->deleteEvent((int) ($vars['id'] ?? 0));
        $this->ok('/admin/yummy/events', 'Yummy event deleted successfully.');
    }

    // Loads the Yummy event form view. //
    private function renderEventEditor(AdminEventFormState $state): void
    {
        $this->view('admin/events/edit', ['viewModel' => EventFormViewModel::fromFormState($state), 'csrfToken' => $this->csrfToken()]);
    }

    // Saves one submitted Yummy event form or re-renders it with errors. //
    private function persistEventForm(callable $stateLoader, callable $saveAction, string $redirect, string $successMessage): void
    {
        try {
            $this->requireCsrfToken();
            $state = $stateLoader();
            if ($state->errors->hasAny()) { $this->renderEventEditor($state); return; }
            $saveAction($state);
            $this->ok($redirect, $successMessage);
        } catch (ConflictException|NotFoundException|ForbiddenException $exception) {
            $this->renderEventEditor(($state ?? $this->service->getCreateEventState())->withFormError($exception->getMessage()));
        }
    }
}
