<?php

namespace App\Controllers\Admin;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Framework\Controller;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Cms\CmsHallFormErrors;
use App\Models\Admin\Cms\CmsHallFormInput;
use App\Services\Admin\Cms\Hall\CmsHallService;
use App\Services\Admin\Cms\Hall\ICmsHallService;
use App\ViewModels\Admin\Halls\HallFormViewModel;
use App\ViewModels\Admin\Halls\HallIndexViewModel;
final class HallsAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(CmsHallService::createDefault());
    }

    public function __construct(private ICmsHallService $cmsHallService) {}

    // GET: Loads the admin hall library. //
    public function showHalls(): void
    {
        $this->requireAdmin();

        try {
            $viewModel = HallIndexViewModel::fromData(
                $this->cmsHallService->getHalls(),
                $this->cmsHallService->getLocations(),
            );

            $this->view('admin/halls/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (ConflictException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/halls/index', [
                'viewModel' => HallIndexViewModel::empty(),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // GET: Loads the create-hall screen. //
    public function showCreateHallForm(): void
    {
        $this->requireAdmin();
        $this->renderCreateForm($this->cmsHallService->buildEmptyHallFormInput(), CmsHallFormErrors::empty());
    }

    // POST: Stores one new hall. //
    public function storeHall(): void
    {
        $this->requireAdmin();
        $input = $this->cmsHallService->buildHallFormInputFromRequest($_POST);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsHallService->validateHallFormInput($input);

            if ($errors->hasAny()) {
                $this->renderCreateForm($input, $errors);
                return;
            }

            $this->cmsHallService->createHallFromInput($input);
            $this->ok('/admin/halls', 'Hall created successfully.');
        } catch (ConflictException|ForbiddenException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsHallFormErrors(form: $exception->getMessage()));
        }
    }

    // GET: Loads one hall into the edit form. //
    public function editHall(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $hall = $this->cmsHallService->getHallById($id);
            $this->renderEditForm($id, $this->cmsHallService->buildHallFormInputFromHall($hall), CmsHallFormErrors::empty());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/halls', $exception->getMessage());
        }
    }

    // POST: Updates one existing hall. //
    public function updateHall(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);
        $input = $this->cmsHallService->buildHallFormInputFromRequest($_POST);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsHallService->validateHallFormInput($input);

            if ($errors->hasAny()) {
                $this->renderEditForm($id, $input, $errors);
                return;
            }

            $this->cmsHallService->updateHallFromInput($id, $input);
            $this->ok('/admin/halls', 'Hall updated successfully.');
        } catch (ConflictException|ForbiddenException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsHallFormErrors(form: $exception->getMessage()));
        } catch (NotFoundException $exception) {
            $this->fail('/admin/halls', $exception->getMessage());
        }
    }

    // POST: Deletes one existing hall. //
    public function deleteHall(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsHallService->deleteHall($id);
            $this->ok('/admin/halls', 'Hall deleted successfully.');
        } catch (NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->fail('/admin/halls', $exception->getMessage());
        }
    }

    // Renders the create-hall screen with the typed hall form viewmodel. //
    private function renderCreateForm(CmsHallFormInput $input, CmsHallFormErrors $errors): void
    {
        $this->view('admin/halls/create', [
            'viewModel' => HallFormViewModel::forCreate($input, $this->cmsHallService->getLocations(), $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-hall screen with the typed hall form viewmodel. //
    private function renderEditForm(int $id, CmsHallFormInput $input, CmsHallFormErrors $errors): void
    {
        $this->view('admin/halls/edit', [
            'viewModel' => HallFormViewModel::forEdit($id, $input, $this->cmsHallService->getLocations(), $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
