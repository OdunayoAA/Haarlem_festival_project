<?php

namespace App\Controllers\Admin;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Framework\Controller;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Cms\CmsLocationFormErrors;
use App\Models\Admin\Cms\CmsLocationFormInput;
use App\Services\Admin\Cms\Location\CmsLocationService;
use App\Services\Admin\Cms\Location\ICmsLocationService;
use App\ViewModels\Admin\Locations\LocationFormViewModel;
use App\ViewModels\Admin\Locations\LocationIndexViewModel;
final class LocationsAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(CmsLocationService::createDefault());
    }

    public function __construct(private ICmsLocationService $cmsLocationService) {}

    // GET: Loads the admin location library. //
    public function showLocations(): void
    {
        $this->requireAdmin();

        try {
            $viewModel = LocationIndexViewModel::fromLocations($this->cmsLocationService->getLocations());
            $this->view('admin/locations/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (ConflictException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/locations/index', [
                'viewModel' => LocationIndexViewModel::empty(),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // GET: Loads the create-location screen. //
    public function showCreateLocationForm(): void
    {
        $this->requireAdmin();
        $this->renderCreateForm($this->cmsLocationService->buildEmptyLocationFormInput(), CmsLocationFormErrors::empty());
    }

    // POST: Stores one new location. //
    public function storeLocation(): void
    {
        $this->requireAdmin();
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
        } catch (ConflictException|ForbiddenException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsLocationFormErrors(form: $exception->getMessage()));
        }
    }

    // GET: Loads one location into the edit form. //
    public function editLocation(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $location = $this->cmsLocationService->getLocationById($id);
            $this->renderEditForm($id, $this->cmsLocationService->buildLocationFormInputFromLocation($location), CmsLocationFormErrors::empty());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/locations', $exception->getMessage());
        }
    }

    // POST: Updates one existing location. //
    public function updateLocation(array $vars = []): void
    {
        $this->requireAdmin();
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
        } catch (ConflictException|ForbiddenException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsLocationFormErrors(form: $exception->getMessage()));
        } catch (NotFoundException $exception) {
            $this->fail('/admin/locations', $exception->getMessage());
        }
    }

    // POST: Deletes one existing location. //
    public function deleteLocation(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsLocationService->deleteLocation($id);
            $this->ok('/admin/locations', 'Location deleted successfully.');
        } catch (NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->fail('/admin/locations', $exception->getMessage());
        }
    }

    // Renders the create-location screen with the typed location form viewmodel. //
    private function renderCreateForm(CmsLocationFormInput $input, CmsLocationFormErrors $errors): void
    {
        $this->view('admin/locations/create', [
            'viewModel' => LocationFormViewModel::forCreate($input, $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-location screen with the typed location form viewmodel. //
    private function renderEditForm(int $id, CmsLocationFormInput $input, CmsLocationFormErrors $errors): void
    {
        $this->view('admin/locations/edit', [
            'viewModel' => LocationFormViewModel::forEdit($id, $input, $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
