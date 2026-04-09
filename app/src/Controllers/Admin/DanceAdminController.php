<?php

namespace App\Controllers\Admin;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Controller;
use App\Models\Admin\Artist\AdminArtistFormState;
use App\Models\Admin\Dance\DanceArtistPageState;
use App\Models\Admin\Dance\DanceLandingPageState;
use App\Models\Admin\Event\AdminEventFormState;
use App\Services\Admin\Dance\DanceAdminService;
use App\Services\Admin\Dance\IDanceAdminService;
use App\ViewModels\Admin\Dance\DanceArtistFormViewModel;
use App\ViewModels\Admin\Dance\DanceArtistIndexViewModel;
use App\ViewModels\Admin\Dance\DanceArtistPageAdminViewModel;
use App\ViewModels\Admin\Dance\DanceLandingPageAdminViewModel;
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
    public function showLandingPageEditor(): void
    {
        $this->requireAdmin();

        try {
            $this->renderLandingPageEditor($this->service->getLandingPageState());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/cms', $exception->getMessage());
        }
    }

    // Post: Updates the fixed Dance landing sections. //
    public function saveLandingPageChanges(): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->service->updateLandingPage($_POST, $_FILES);
            $this->ok('/admin/dance', 'Dance landing page updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getLandingPageState()->withFormError($exception->getMessage());
            $this->renderLandingPageEditor($state);
        }
    }

    // Loads the fixed Dance landing editor view. //
    private function renderLandingPageEditor(DanceLandingPageState $state): void
    {
        $this->view('admin/dance/landing', [
            'viewModel' => DanceLandingPageAdminViewModel::fromState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the fixed dance artist detail editor. //
    public function editArtistPage(array $vars = []): void
    {
        $this->requireAdmin();
        $artistId = (int) ($vars['id'] ?? 0);

        try {
            $this->renderArtistPageEditor($this->service->getArtistPageState($artistId), $artistId);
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
            $this->renderArtistPageEditor($state, $artistId);
        }
    }

    // Loads the fixed dance artist detail editor view. //
    private function renderArtistPageEditor(DanceArtistPageState $state, int $artistId): void
    {
        $this->view('admin/dance/artist_page', [
            'viewModel' => DanceArtistPageAdminViewModel::fromState($state, $artistId),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Get: Loads the Dance event library. //
    public function showEventList(): void
    {
        $this->requireAdmin();
        $this->view('admin/events/index', ['viewModel' => EventIndexViewModel::fromSummaries($this->service->getEvents(), EventType::Dance), 'csrfToken' => $this->csrfToken()]);
    }

    // Get: Loads the Dance create-event form. //
    public function showCreateEventEditor(): void
    {
        $this->requireAdmin();
        $this->renderEventEditor($this->service->getCreateEventState());
    }

    // Post: Stores one new Dance event. //
    public function createEventFromForm(): void
    {
        $this->requireAdmin();
        $this->persistEventForm(fn(): AdminEventFormState => $this->service->getSubmittedCreateEventState($_POST, $_FILES), fn(AdminEventFormState $state): int => $this->service->createEvent($state, $this->sessionUserId()), '/admin/dance/events', 'Dance event created successfully.');
    }

    // Get: Loads one Dance event into the edit form. //
    public function showEditEventEditor(array $vars = []): void
    {
        $this->requireAdmin();
        $this->renderEventEditor($this->service->getEditEventState((int) ($vars['id'] ?? 0)));
    }

    // Post: Updates one Dance event. //
    public function saveEventChanges(array $vars = []): void
    {
        $this->requireAdmin();
        $eventId = (int) ($vars['id'] ?? 0);
        $this->persistEventForm(fn(): AdminEventFormState => $this->service->getSubmittedEditEventState($eventId, $_POST, $_FILES), fn(AdminEventFormState $state): bool => $this->service->updateEvent($state), '/admin/dance/events', 'Dance event updated successfully.');
    }

    // Post: Deletes one Dance event. //
    public function removeEvent(array $vars = []): void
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
    public function showCreateArtistEditor(): void
    {
        $this->requireAdmin();
        $this->renderArtistEditor($this->service->getCreateArtistState());
    }

    // Post: Stores one new Dance artist. //
    public function createArtistFromForm(): void
    {
        $this->requireAdmin();
        $this->persistArtistForm(fn(): AdminArtistFormState => $this->service->getSubmittedCreateArtistState($_POST, $_FILES), fn(AdminArtistFormState $state): int => $this->service->createArtist($state, $this->sessionUserId()), '/admin/dance/artists', 'Dance artist created successfully.');
    }

    // Get: Loads one Dance artist into the edit form. //
    public function showEditArtistEditor(array $vars = []): void
    {
        $this->requireAdmin();
        $this->renderArtistEditor($this->service->getEditArtistState((int) ($vars['id'] ?? 0)));
    }

    // Post: Updates one Dance artist. //
    public function saveArtistChanges(array $vars = []): void
    {
        $this->requireAdmin();
        $artistId = (int) ($vars['id'] ?? 0);
        $this->persistArtistForm(fn(): AdminArtistFormState => $this->service->getSubmittedEditArtistState($artistId, $_POST, $_FILES), fn(AdminArtistFormState $state): bool => $this->service->updateArtist($state), '/admin/dance/artists', 'Dance artist updated successfully.');
    }

    // Post: Deletes one Dance artist. //
    public function removeArtist(array $vars = []): void
    {
        $this->requireAdmin();
        $this->requireCsrfToken();
        $this->service->deleteArtist((int) ($vars['id'] ?? 0));
        $this->ok('/admin/dance/artists', 'Dance artist deleted successfully.');
    }

    // Loads the Dance event form view. //
    private function renderEventEditor(AdminEventFormState $state): void
    {
        $this->view('admin/events/edit', ['viewModel' => EventFormViewModel::fromFormState($state), 'csrfToken' => $this->csrfToken()]);
    }

    // Loads the Dance artist form view. //
    private function renderArtistEditor(AdminArtistFormState $state): void
    {
        $viewModel = DanceArtistFormViewModel::fromState($state);
        $this->view('admin/dance/artists/edit', ['viewModel' => $viewModel, 'csrfToken' => $this->csrfToken()]);
    }

    // Saves one submitted Dance event form or re-renders it with errors. //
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

    // Saves one submitted Dance artist form or re-renders it with errors. //
    private function persistArtistForm(callable $stateLoader, callable $saveAction, string $redirect, string $successMessage): void
    {
        try {
            $this->requireCsrfToken();
            $state = $stateLoader();
            if ($state->errors->hasAny()) { $this->renderArtistEditor($state); return; }
            $saveAction($state);
            $this->ok($redirect, $successMessage);
        } catch (ConflictException|NotFoundException|ForbiddenException $exception) {
            $this->renderArtistEditor(($state ?? $this->service->getCreateArtistState())->withFormError($exception->getMessage()));
        }
    }
}
