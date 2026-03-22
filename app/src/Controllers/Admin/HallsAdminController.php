<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Cms\CmsHallFormErrors;
use App\Models\Cms\CmsHallFormInput;
use App\Services\Cms\Hall\CmsHallService;
use App\Services\Cms\Hall\ICmsHallService;
use App\ViewModels\Admin\Halls\HallFormViewModel;
use App\ViewModels\Admin\Halls\HallIndexViewModel;
use RuntimeException;

final class HallsAdminController extends Controller
{
    public function __construct(private ?ICmsHallService $cmsHallService = null)
    {
        $this->cmsHallService = $this->cmsHallService ?? new CmsHallService();
    }

    // Loads the admin hall library.
    public function index(): void
    {
        $this->requireRole('admin');

        try {
            $viewModel = HallIndexViewModel::fromData(
                $this->cmsHallService->getHalls(),
                $this->cmsHallService->getLocations(),
            );

            $this->view('admin/halls/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/halls/index', [
                'viewModel' => HallIndexViewModel::empty(),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // Loads the create-hall screen.
    public function create(): void
    {
        $this->requireRole('admin');
        $this->renderCreateForm($this->cmsHallService->buildEmptyHallFormInput(), CmsHallFormErrors::empty());
    }

    // Stores one new hall.
    public function store(): void
    {
        $this->requireRole('admin');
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
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsHallFormErrors(form: $exception->getMessage()));
        }
    }

    // Loads one hall into the edit form.
    public function edit(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $hall = $this->cmsHallService->getHallById($id);

            if ($hall === null) {
                $this->fail('/admin/halls', 'Hall not found.');
                return;
            }

            $this->renderEditForm($id, $this->cmsHallService->buildHallFormInputFromHall($hall), CmsHallFormErrors::empty());
        } catch (RuntimeException $exception) {
            $this->fail('/admin/halls', $exception->getMessage());
        }
    }

    // Updates one existing hall.
    public function update(array $vars = []): void
    {
        $this->requireRole('admin');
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
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsHallFormErrors(form: $exception->getMessage()));
        }
    }

    // Deletes one existing hall.
    public function delete(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsHallService->deleteHall($id);
            $this->ok('/admin/halls', 'Hall deleted successfully.');
        } catch (RuntimeException $exception) {
            $this->fail('/admin/halls', $exception->getMessage());
        }
    }

    // Renders the create-hall screen with the typed hall form viewmodel.
    private function renderCreateForm(CmsHallFormInput $input, CmsHallFormErrors $errors): void
    {
        $this->view('admin/halls/create', [
            'viewModel' => HallFormViewModel::forCreate($input, $this->cmsHallService->getLocations(), $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-hall screen with the typed hall form viewmodel.
    private function renderEditForm(int $id, CmsHallFormInput $input, CmsHallFormErrors $errors): void
    {
        $this->view('admin/halls/edit', [
            'viewModel' => HallFormViewModel::forEdit($id, $input, $this->cmsHallService->getLocations(), $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
