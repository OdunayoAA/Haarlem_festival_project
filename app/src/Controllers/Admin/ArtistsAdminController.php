<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Services\Cms\CmsArtistService;
use App\Services\Cms\ICmsArtistService;
use App\ViewModels\Admin\AdminSelectOptionViewModel;
use App\ViewModels\Admin\Artists\ArtistFormViewModel;
use App\ViewModels\Admin\Artists\ArtistIndexViewModel;
use App\ViewModels\Admin\Artists\ArtistListItemViewModel;
use RuntimeException;

final class ArtistsAdminController extends Controller
{
    public function __construct(private ?ICmsArtistService $cmsArtistService = null)
    {
        $this->cmsArtistService = $this->cmsArtistService ?? new CmsArtistService();
    }

    // Loads the shared admin artist library.
    public function index(): void
    {
        $this->requireRole('admin');
        $selectedType = trim((string) ($_GET['type'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));

        try {
            $managedArtists = $this->cmsArtistService->getManagedArtists();
            $options = $this->cmsArtistService->getArtistFormOptions();
            $items = array_map(
                static fn($managedArtist): ArtistListItemViewModel => ArtistListItemViewModel::fromManagedArtist($managedArtist),
                $managedArtists
            );

            $items = array_values(array_filter(
                $items,
                static function (ArtistListItemViewModel $item) use ($selectedType, $search): bool {
                    if ($selectedType !== '' && strcasecmp($item->type, $selectedType) !== 0) {
                        return false;
                    }

                    if ($search !== '' && stripos($item->name, $search) === false) {
                        return false;
                    }

                    return true;
                }
            ));

            $viewModel = new ArtistIndexViewModel(
                items: $items,
                typeOptions: $this->buildTypeOptions($options->artistTypes, $selectedType),
                selectedType: $selectedType,
                search: $search,
                totalArtists: count($items),
            );

            $this->view('admin/artists/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/artists/index', [
                'viewModel' => new ArtistIndexViewModel(
                    items: [],
                    typeOptions: [new AdminSelectOptionViewModel('', 'All artist types', true)],
                    selectedType: $selectedType,
                    search: $search,
                    totalArtists: 0,
                ),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // Loads the shared create-artist screen.
    public function create(): void
    {
        $this->requireRole('admin');
        $this->renderCreateForm(CmsArtistFormInput::empty(), CmsArtistFormErrors::empty());
    }

    // Stores one new shared artist and its linked sessions.
    public function store(): void
    {
        $this->requireRole('admin');
        $input = CmsArtistFormInput::fromRequest($_POST, $_FILES);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsArtistService->validateArtistFormInput($input);

            if ($errors->hasAny()) {
                $this->renderCreateForm($input, $errors);
                return;
            }

            $this->cmsArtistService->createArtistFromInput($input);
            $this->ok('/admin/artists', 'Artist created successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsArtistFormErrors(form: $exception->getMessage()));
        }
    }

    // Loads one shared artist into the edit form.
    public function edit(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $artist = $this->cmsArtistService->getArtistById($id);

            if ($artist === null) {
                $this->fail('/admin/artists', 'Artist not found.');
                return;
            }

            $this->renderEditForm($id, $this->cmsArtistService->buildArtistFormInputFromArtist($artist), CmsArtistFormErrors::empty());
        } catch (RuntimeException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // Updates one shared artist and its linked sessions.
    public function update(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);
        $input = CmsArtistFormInput::fromRequest($_POST, $_FILES);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsArtistService->validateArtistFormInput($input, $id);

            if ($errors->hasAny()) {
                $this->renderEditForm($id, $input, $errors);
                return;
            }

            $this->cmsArtistService->updateArtistFromInput($id, $input);
            $this->ok('/admin/artists', 'Artist updated successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsArtistFormErrors(form: $exception->getMessage()));
        }
    }

    // Deletes one shared artist and its linked records.
    public function delete(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsArtistService->deleteArtist($id);
            $this->ok('/admin/artists', 'Artist deleted successfully.');
        } catch (RuntimeException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // Renders the create-artist screen with the typed artist form viewmodel.
    private function renderCreateForm(CmsArtistFormInput $input, CmsArtistFormErrors $errors): void
    {
        $viewModel = ArtistFormViewModel::forCreate(
            input: $input,
            options: $this->cmsArtistService->getArtistFormOptions(),
            errors: $errors,
        );

        $this->view('admin/artists/create', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-artist screen with the typed artist form viewmodel.
    private function renderEditForm(int $id, CmsArtistFormInput $input, CmsArtistFormErrors $errors): void
    {
        $viewModel = ArtistFormViewModel::forEdit(
            id: $id,
            input: $input,
            options: $this->cmsArtistService->getArtistFormOptions(),
            errors: $errors,
        );

        $this->view('admin/artists/edit', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    /**
     * @param string[] $artistTypes
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed artist type filter for the artist library.
    private function buildTypeOptions(array $artistTypes, string $selectedType): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'All artist types', $selectedType === ''),
        ];

        foreach ($artistTypes as $artistType) {
            $options[] = new AdminSelectOptionViewModel(
                value: $artistType,
                label: $artistType,
                selected: strcasecmp($selectedType, $artistType) === 0,
            );
        }

        return $options;
    }
}