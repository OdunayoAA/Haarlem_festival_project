<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Cms\CmsLocationFormErrors;
use App\Models\Cms\CmsLocationFormInput;
use App\Services\Cms\Location\CmsLocationService;
use App\Services\Cms\Location\ICmsLocationService;
use App\ViewModels\Admin\Locations\LocationFormViewModel;
use App\ViewModels\Admin\Locations\LocationIndexViewModel;
use RuntimeException;

final class LocationsAdminController extends Controller
{
    public function __construct(private ?ICmsLocationService $cmsLocationService = null)
    {
        $this->cmsLocationService = $this->cmsLocationService ?? new CmsLocationService();
    }

    // Loads the admin location library.
    public function index(): void
    {
        $this->requireRole('admin');

        try {
            $viewModel = LocationIndexViewModel::fromLocations($this->cmsLocationService->getLocations());
            $this->view('admin/locations/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/locations/index', [
                'viewModel' => LocationIndexViewModel::empty(),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // Loads the create-location screen.
    public function create(): void
    {
        $this->requireRole('admin');
        $this->renderCreateForm($this->cmsLocationService->buildEmptyLocationFormInput(), CmsLocationFormErrors::empty());
    }

    // Stores one new location.
    public function store(): void
    {
        $this->requireRole('admin');
        $input = $this->cmsLocationService->buildLocationFormInputFromRequest($_POST);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsLocationService->validateLocationFormInput($input);

            if ($errors->hasAny()) {
                $this->renderCreateForm($input, $errors);
                return;
            }

            $this->cmsLocationService->createLocationFromInput($input);
            $this->ok('/admin/locations', 'Location created successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsLocationFormErrors(form: $exception->getMessage()));
        }
    }

    // Loads one location into the edit form.
    public function edit(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $location = $this->cmsLocationService->getLocationById($id);

            if ($location === null) {
                $this->fail('/admin/locations', 'Location not found.');
                return;
            }

            $this->renderEditForm($id, $this->cmsLocationService->buildLocationFormInputFromLocation($location), CmsLocationFormErrors::empty());
        } catch (RuntimeException $exception) {
            $this->fail('/admin/locations', $exception->getMessage());
        }
    }

    // Updates one existing location.
    public function update(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);
        $input = $this->cmsLocationService->buildLocationFormInputFromRequest($_POST);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsLocationService->validateLocationFormInput($input);

            if ($errors->hasAny()) {
                $this->renderEditForm($id, $input, $errors);
                return;
            }

            $this->cmsLocationService->updateLocationFromInput($id, $input);
            $this->ok('/admin/locations', 'Location updated successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsLocationFormErrors(form: $exception->getMessage()));
        }
    }

    // Deletes one existing location.
    public function delete(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsLocationService->deleteLocation($id);
            $this->ok('/admin/locations', 'Location deleted successfully.');
        } catch (RuntimeException $exception) {
            $this->fail('/admin/locations', $exception->getMessage());
        }
    }

    // Renders the create-location screen with the typed location form viewmodel.
    private function renderCreateForm(CmsLocationFormInput $input, CmsLocationFormErrors $errors): void
    {
        $this->view('admin/locations/create', [
            'viewModel' => LocationFormViewModel::forCreate($input, $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-location screen with the typed location form viewmodel.
    private function renderEditForm(int $id, CmsLocationFormInput $input, CmsLocationFormErrors $errors): void
    {
        $this->view('admin/locations/edit', [
            'viewModel' => LocationFormViewModel::forEdit($id, $input, $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
