<?php

namespace App\Controllers\Admin;

use App\Exceptions\CmsArtistException;
use App\Exceptions\CmsPageException;
use App\Framework\Controller;
use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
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
        $options = $this->cmsArtistService->getArtistFormOptions();
        $viewModel = ArtistIndexViewModel::fromManagedArtists(
            managedArtists: $managedArtists,
            artistTypes: $options->artistTypes,
            selectedType: $selectedType,
            search: $search,
        );

        $this->view('admin/artists/index', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Loads the shared create-artist screen.
    public function create(): void
    {
        $this->requireAdmin();

        try {
            $this->renderCreateForm(
                CmsArtistFormInput::empty(),
                CmsArtistFormErrors::empty(),
                $this->cmsArtistService->buildDetailBlocksForCreate(),
            );
        } catch (CmsArtistException|CmsPageException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // Stores one new shared artist and its linked sessions.
    public function store(): void
    {
        $this->requireAdmin();
        $input = CmsArtistFormInput::fromRequest($_POST, $_FILES);
        $detailBlocks = [];

        try {
            $this->requireCsrfToken();
            $detailBlocks = $this->cmsArtistService->buildSubmittedDetailBlocksForCreate($_POST, $_FILES);
            $errors = $this->cmsArtistService->validateArtistFormInput($input);

            if ($errors->hasAny() || $this->cmsArtistService->detailBlocksHaveErrors($detailBlocks)) {
                $this->renderCreateForm($input, $errors, $detailBlocks);
                return;
            }

            $this->cmsArtistService->createArtistFromInput($input, $this->sessionUserId(), $detailBlocks);
            $this->ok('/admin/artists', 'Artist created successfully.');
        } catch (CmsArtistException|CmsPageException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsArtistFormErrors(form: $exception->getMessage()), $detailBlocks);
        }
    }

    // Loads one shared artist into the edit form.
    public function edit(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $artist = $this->cmsArtistService->getArtistById($id);

            if ($artist === null) {
                $this->fail('/admin/artists', 'Artist not found.');
                return;
            }

            $this->renderEditForm(
                $id,
                $this->cmsArtistService->buildArtistFormInputFromArtist($artist),
                CmsArtistFormErrors::empty(),
                $this->cmsArtistService->buildDetailBlocksFromArtist($artist),
            );
        } catch (CmsArtistException|CmsPageException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // Updates one shared artist and its linked sessions.
    public function update(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);
        $input = CmsArtistFormInput::fromRequest($_POST, $_FILES);
        $detailBlocks = [];

        try {
            $this->requireCsrfToken();
            $detailBlocks = $this->cmsArtistService->buildSubmittedDetailBlocksFromArtist($id, $_POST, $_FILES);
            $errors = $this->cmsArtistService->validateArtistFormInput($input, $id);

            if ($errors->hasAny() || $this->cmsArtistService->detailBlocksHaveErrors($detailBlocks)) {
                $this->renderEditForm($id, $input, $errors, $detailBlocks);
                return;
            }

            $this->cmsArtistService->updateArtistFromInput($id, $input, $detailBlocks);
            $this->ok('/admin/artists', 'Artist updated successfully.');
        } catch (CmsArtistException|CmsPageException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsArtistFormErrors(form: $exception->getMessage()), $detailBlocks);
        }
    }

    // Deletes one shared artist and its linked records.
    public function delete(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsArtistService->deleteArtist($id);
            $this->ok('/admin/artists', 'Artist deleted successfully.');
        } catch (CmsArtistException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // Renders the create-artist screen with the typed artist form viewmodel.
    private function renderCreateForm(CmsArtistFormInput $input, CmsArtistFormErrors $errors, array $detailBlocks): void
    {
        $viewModel = ArtistFormViewModel::forCreate(
            input: $input,
            options: $this->cmsArtistService->getArtistFormOptions(),
            errors: $errors,
            detailBlocks: $detailBlocks,
        );

        $this->view('admin/artists/create', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-artist screen with the typed artist form viewmodel.
    private function renderEditForm(int $id, CmsArtistFormInput $input, CmsArtistFormErrors $errors, array $detailBlocks): void
    {
        $viewModel = ArtistFormViewModel::forEdit(
            id: $id,
            input: $input,
            options: $this->cmsArtistService->getArtistFormOptions(),
            errors: $errors,
            detailBlocks: $detailBlocks,
        );

        $this->view('admin/artists/edit', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
