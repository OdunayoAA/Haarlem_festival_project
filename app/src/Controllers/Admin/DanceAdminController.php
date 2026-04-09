<?php

namespace App\Controllers\Admin;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Controller;
use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Artist\AdminArtistFormState;
use App\Models\Admin\Event\AdminEventFormState;
use App\Services\Admin\Dance\DanceAdminService;
use App\Services\Admin\Dance\IDanceAdminService;
use App\ViewModels\Admin\Dance\DanceAdminViewModel;
use App\ViewModels\Admin\Dance\DanceArtistFormViewModel;
use App\ViewModels\Admin\Dance\DanceArtistIndexViewModel;
use App\ViewModels\Admin\Events\EventFormViewModel;
use App\ViewModels\Admin\Events\EventIndexViewModel;

final class DanceAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(DanceAdminService::createDefault());
    }

    public function __construct(private IDanceAdminService $service) {}

    // Get: Loads the fixed Dance landing editor. //
    public function edit(): void
    {
        $this->requireAdmin();

        try {
            $this->renderState($this->service->getPageState());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/cms', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Dance landing sections. //
    public function update(): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->service->updatePage($_POST, $_FILES);
            $this->ok('/admin/dance', 'Dance landing page updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getPageState()->withFormError($exception->getMessage());
            $this->renderState($state);
        }
    }

    // Loads the fixed Dance landing editor view. //
    private function renderState(EditablePageState $state): void
    {
        $this->view('admin/content/edit', [
            'viewModel' => DanceAdminViewModel::fromState($state, 'Edit Dance Landing Page', '/admin/dance', '/admin/cms', 'Back to Dashboard'),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the fixed dance artist detail editor. //
    public function editArtistPage(array $vars = []): void
    {
        $this->requireAdmin();
        $artistId = (int) ($vars['id'] ?? 0);

        try {
            $this->renderArtistState($this->service->getArtistPageState($artistId), $artistId);
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/dance/artists', $exception->getMessage());
        }
    }

    // Post: Updates the fixed dance artist detail sections. //
    public function updateArtistPage(array $vars = []): void
    {
        $this->requireAdmin();
        $artistId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->service->updateArtistPage($artistId, $_POST, $_FILES);
            $this->ok('/admin/dance/artists/' . $artistId . '/page', 'Dance artist detail page updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getArtistPageState($artistId)->withFormError($exception->getMessage());
            $this->renderArtistState($state, $artistId);
        }
    }

    // Loads the fixed dance artist detail editor view. //
    private function renderArtistState(EditablePageState $state, int $artistId): void
    {
        $this->view('admin/content/edit', [
            'viewModel' => DanceAdminViewModel::fromState($state, 'Edit Dance Artist Detail Page: ' . trim((string) ($state->page->title ?? '')), '/admin/dance/artists/' . $artistId . '/page', '/admin/dance/artists', 'Back to Artists'),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the Dance event library. //
    public function showEvents(): void
    {
        $this->requireAdmin();
        $this->view('admin/events/index', ['viewModel' => EventIndexViewModel::fromSummaries($this->service->getEvents(), EventType::Dance), 'csrfToken' => $this->csrfToken()]);
    }

    // Get: Loads the Dance create-event form. //
    public function showCreateEventForm(): void
    {
        $this->requireAdmin();
        $this->renderEventForm($this->service->getCreateEventState());
    }

    // Post: Stores one new Dance event. //
    public function storeEvent(): void
    {
        $this->requireAdmin();
        $this->saveEvent(fn(): AdminEventFormState => $this->service->getSubmittedCreateEventState($_POST, $_FILES), fn(AdminEventFormState $state): int => $this->service->createEvent($state, $this->sessionUserId()), '/admin/dance/events', 'Dance event created successfully.');
    }

    // Get: Loads one Dance event into the edit form. //
    public function editEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $this->renderEventForm($this->service->getEditEventState((int) ($vars['id'] ?? 0)));
    }

    // Post: Updates one Dance event. //
    public function updateEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);
        $this->saveEvent(fn(): AdminEventFormState => $this->service->getSubmittedEditEventState($eventId, $_POST, $_FILES), fn(AdminEventFormState $state): bool => $this->service->updateEvent($state), '/admin/dance/events', 'Dance event updated successfully.');
    }

    // Post: Deletes one Dance event. //
    public function deleteEvent(array $vars = []): void
    {
        $this->requireAdmin();
        $this->requireCsrfToken();
        $this->service->deleteEvent((int) ($vars['id'] ?? 0));
        $this->ok('/admin/dance/events', 'Dance event deleted successfully.');
    }

    // Get: Loads the Dance artist library. //
    public function showArtists(): void
    {
        $this->requireAdmin();
        $viewModel = DanceArtistIndexViewModel::fromArtists($this->service->getArtists());
        $this->view('admin/dance/artists/index', ['viewModel' => $viewModel, 'csrfToken' => $this->csrfToken()]);
    }

    // Get: Loads the Dance create-artist form. //
    public function showCreateArtistForm(): void
    {
        $this->requireAdmin();
        $this->renderArtistForm($this->service->getCreateArtistState());
    }

    // Post: Stores one new Dance artist. //
    public function storeArtist(): void
    {
        $this->requireAdmin();
        $this->saveArtist(fn(): AdminArtistFormState => $this->service->getSubmittedCreateArtistState($_POST, $_FILES), fn(AdminArtistFormState $state): int => $this->service->createArtist($state, $this->sessionUserId()), '/admin/dance/artists', 'Dance artist created successfully.');
    }

    // Get: Loads one Dance artist into the edit form. //
    public function editArtist(array $vars = []): void
    {
        $this->requireAdmin();
        $this->renderArtistForm($this->service->getEditArtistState((int) ($vars['id'] ?? 0)));
    }

    // Post: Updates one Dance artist. //
    public function updateArtist(array $vars = []): void
    {
        $this->requireAdmin();
        $artistId = (int) ($vars['id'] ?? 0);
        $this->saveArtist(fn(): AdminArtistFormState => $this->service->getSubmittedEditArtistState($artistId, $_POST, $_FILES), fn(AdminArtistFormState $state): bool => $this->service->updateArtist($state), '/admin/dance/artists', 'Dance artist updated successfully.');
    }

    // Post: Deletes one Dance artist. //
    public function deleteArtist(array $vars = []): void
    {
        $this->requireAdmin();
        $this->requireCsrfToken();
        $this->service->deleteArtist((int) ($vars['id'] ?? 0));
        $this->ok('/admin/dance/artists', 'Dance artist deleted successfully.');
    }

    // Loads the Dance event form view. //
    private function renderEventForm(AdminEventFormState $state): void
    {
        $this->view('admin/events/edit', ['viewModel' => EventFormViewModel::fromFormState($state), 'csrfToken' => $this->csrfToken()]);
    }

    // Loads the Dance artist form view. //
    private function renderArtistForm(AdminArtistFormState $state): void
    {
        $viewModel = DanceArtistFormViewModel::fromState($state);
        $this->view('admin/dance/artists/edit', ['viewModel' => $viewModel, 'csrfToken' => $this->csrfToken()]);
    }

    // Saves one submitted Dance event form or re-renders it with errors. //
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

    // Saves one submitted Dance artist form or re-renders it with errors. //
    private function saveArtist(callable $stateLoader, callable $saveAction, string $redirect, string $successMessage): void
    {
        try {
            $this->requireCsrfToken();
            $state = $stateLoader();
            if ($state->errors->hasAny()) { $this->renderArtistForm($state); return; }
            $saveAction($state);
            $this->ok($redirect, $successMessage);
        } catch (ConflictException|NotFoundException|ForbiddenException $exception) {
            $this->renderArtistForm(($state ?? $this->service->getCreateArtistState())->withFormError($exception->getMessage()));
        }
    }
}
