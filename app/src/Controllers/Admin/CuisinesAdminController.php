<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Cms\CmsCuisineFormErrors;
use App\Models\Cms\CmsCuisineFormInput;
use App\Services\Cms\Cuisine\CmsCuisineService;
use App\Services\Cms\Cuisine\ICmsCuisineService;
use App\ViewModels\Admin\Cuisines\CuisineFormViewModel;
use App\ViewModels\Admin\Cuisines\CuisineIndexViewModel;
use RuntimeException;

final class CuisinesAdminController extends Controller
{
    public function __construct(private ?ICmsCuisineService $cmsCuisineService = null)
    {
        $this->cmsCuisineService = $this->cmsCuisineService ?? new CmsCuisineService();
    }

    // Loads the admin cuisine library.
    public function index(): void
    {
        $this->requireRole('admin');

        try {
            $viewModel = CuisineIndexViewModel::fromCuisines($this->cmsCuisineService->getCuisines());
            $this->view('admin/cuisines/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/cuisines/index', [
                'viewModel' => CuisineIndexViewModel::empty(),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // Loads the create-cuisine screen.
    public function create(): void
    {
        $this->requireRole('admin');
        $this->renderCreateForm($this->cmsCuisineService->buildEmptyCuisineFormInput(), CmsCuisineFormErrors::empty());
    }

    // Stores one new cuisine.
    public function store(): void
    {
        $this->requireRole('admin');
        $input = $this->cmsCuisineService->buildCuisineFormInputFromRequest($_POST);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsCuisineService->validateCuisineFormInput($input);

            if ($errors->hasAny()) {
                $this->renderCreateForm($input, $errors);
                return;
            }

            $this->cmsCuisineService->createCuisineFromInput($input);
            $this->ok('/admin/cuisines', 'Cuisine created successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsCuisineFormErrors(form: $exception->getMessage()));
        }
    }

    // Loads one cuisine into the edit form.
    public function edit(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $cuisine = $this->cmsCuisineService->getCuisineById($id);

            if ($cuisine === null) {
                $this->fail('/admin/cuisines', 'Cuisine not found.');
                return;
            }

            $this->renderEditForm($id, $this->cmsCuisineService->buildCuisineFormInputFromCuisine($cuisine), CmsCuisineFormErrors::empty());
        } catch (RuntimeException $exception) {
            $this->fail('/admin/cuisines', $exception->getMessage());
        }
    }

    // Updates one existing cuisine.
    public function update(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);
        $input = $this->cmsCuisineService->buildCuisineFormInputFromRequest($_POST);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsCuisineService->validateCuisineFormInput($input);

            if ($errors->hasAny()) {
                $this->renderEditForm($id, $input, $errors);
                return;
            }

            $this->cmsCuisineService->updateCuisineFromInput($id, $input);
            $this->ok('/admin/cuisines', 'Cuisine updated successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsCuisineFormErrors(form: $exception->getMessage()));
        }
    }

    // Deletes one existing cuisine.
    public function delete(array $vars = []): void
    {
        $this->requireRole('admin');
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsCuisineService->deleteCuisine($id);
            $this->ok('/admin/cuisines', 'Cuisine deleted successfully.');
        } catch (RuntimeException $exception) {
            $this->fail('/admin/cuisines', $exception->getMessage());
        }
    }

    // Renders the create-cuisine screen with the typed cuisine form viewmodel.
    private function renderCreateForm(CmsCuisineFormInput $input, CmsCuisineFormErrors $errors): void
    {
        $this->view('admin/cuisines/create', [
            'viewModel' => CuisineFormViewModel::forCreate($input, $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-cuisine screen with the typed cuisine form viewmodel.
    private function renderEditForm(int $id, CmsCuisineFormInput $input, CmsCuisineFormErrors $errors): void
    {
        $this->view('admin/cuisines/edit', [
            'viewModel' => CuisineFormViewModel::forEdit($id, $input, $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
