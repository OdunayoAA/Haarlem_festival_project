<?php

namespace App\Controllers\Admin;

use App\Exceptions\CmsArtistException;
use App\Exceptions\CmsPageException;
use App\Framework\Controller;
use App\Models\Cms\CmsArtistEditorState;
use App\Services\Cms\Artist\CmsArtistService;
use App\Services\Cms\Artist\ICmsArtistService;
use App\ViewModels\Admin\Artists\ArtistFormViewModel;
use App\ViewModels\Admin\Artists\ArtistIndexViewModel;

final class ArtistsAdminController extends Controller
{
    public function __construct(private ?ICmsArtistService $cmsArtistService = null)
    {
        $this->cmsArtistService = $this->cmsArtistService ?? new CmsArtistService();
    }

    // Loads the shared admin artist library.
    public function index(): void
    {
        $this->requireAdmin();
        $selectedType = trim((string) ($_GET['type'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));
        $managedArtists = $this->cmsArtistService->getManagedArtists();
        $artistTypes = $this->cmsArtistService->getArtistFormOptions()->artistTypes;
        $viewModel = ArtistIndexViewModel::fromManagedArtists($managedArtists, $artistTypes, $selectedType, $search);
        $this->view('admin/artists/index', ['viewModel' => $viewModel, 'csrfToken' => $this->csrfToken()]);
    }

    // Loads the shared create-artist screen.
    public function create(): void
    {
        $this->requireAdmin();

        try {
            $this->renderForm($this->cmsArtistService->getCreateEditorState());
        } catch (CmsArtistException|CmsPageException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // Stores one new shared artist and its linked sessions.
    public function store(): void
    {
        $this->requireAdmin();
        $this->saveSubmittedState(
            fn(): CmsArtistEditorState => $this->cmsArtistService->getSubmittedCreateEditorState($_POST, $_FILES),
            fn(CmsArtistEditorState $state): int => $this->cmsArtistService->createArtist($state, $this->sessionUserId()),
            '/admin/artists',
            'Artist created successfully.',
        );
    }

    // Loads one shared artist into the edit form.
    public function edit(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->renderForm($this->cmsArtistService->getEditEditorState((int) ($vars['id'] ?? 0)));
        } catch (CmsArtistException|CmsPageException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // Updates one shared artist and its linked sessions.
    public function update(array $vars = []): void
    {
        $this->requireAdmin();
        $artistId = (int) ($vars['id'] ?? 0);
        $this->saveSubmittedState(
            fn(): CmsArtistEditorState => $this->cmsArtistService->getSubmittedEditEditorState($artistId, $_POST, $_FILES),
            fn(CmsArtistEditorState $state): bool => $this->cmsArtistService->updateArtist($state),
            '/admin/artists',
            'Artist updated successfully.',
        );
    }

    // Deletes one shared artist and its linked records.
    public function delete(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->cmsArtistService->deleteArtist((int) ($vars['id'] ?? 0));
            $this->ok('/admin/artists', 'Artist deleted successfully.');
        } catch (CmsArtistException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // Handles one submitted Dance artist form with the shared CMS save flow.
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
        } catch (CmsArtistException|CmsPageException $exception) {
            $this->renderFailure($state, $exception->getMessage());
        }
    }

    // Renders the shared artist form screen with the typed artist form viewmodel.
    private function renderForm(CmsArtistEditorState $state): void
    {
        $this->view('admin/artists/edit', [
            'viewModel' => ArtistFormViewModel::fromEditorState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Shows the save failure on the artist form when a submitted state is available.
    private function renderFailure(?CmsArtistEditorState $state, string $message): void
    {
        if ($state === null) {
            $this->fail('/admin/artists', $message);
            return;
        }

        $this->error($message);
        $this->renderForm($state->withFormError($message));
    }
}