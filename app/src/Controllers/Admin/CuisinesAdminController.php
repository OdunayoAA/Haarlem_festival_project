<?php

namespace App\Controllers\Admin;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Framework\Controller;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Cms\CmsCuisineFormErrors;
use App\Models\Admin\Cms\CmsCuisineFormInput;
use App\Services\Admin\Cms\Cuisine\CmsCuisineService;
use App\Services\Admin\Cms\Cuisine\ICmsCuisineService;
use App\ViewModels\Admin\Cuisines\CuisineFormViewModel;
use App\ViewModels\Admin\Cuisines\CuisineIndexViewModel;
final class CuisinesAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(CmsCuisineService::createDefault());
    }

    public function __construct(private ICmsCuisineService $cmsCuisineService) {}

    // GET: Loads the admin cuisine library. //
    public function showCuisines(): void
    {
        $this->requireAdmin();

        try {
            $viewModel = CuisineIndexViewModel::fromCuisines($this->cmsCuisineService->getCuisines());
            $this->view('admin/cuisines/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (ConflictException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/cuisines/index', [
                'viewModel' => CuisineIndexViewModel::empty(),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // GET: Loads the create-cuisine screen. //
    public function showCreateCuisineForm(): void
    {
        $this->requireAdmin();
        $this->renderCreateForm($this->cmsCuisineService->buildEmptyCuisineFormInput(), CmsCuisineFormErrors::empty());
    }

    // POST: Stores one new cuisine. //
    public function storeCuisine(): void
    {
        $this->requireAdmin();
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
        } catch (ConflictException|ForbiddenException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsCuisineFormErrors(form: $exception->getMessage()));
        }
    }

    // GET: Loads one cuisine into the edit form. //
    public function editCuisine(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $cuisine = $this->cmsCuisineService->getCuisineById($id);
            $this->renderEditForm($id, $this->cmsCuisineService->buildCuisineFormInputFromCuisine($cuisine), CmsCuisineFormErrors::empty());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/cuisines', $exception->getMessage());
        }
    }

    // POST: Updates one existing cuisine. //
    public function updateCuisine(array $vars = []): void
    {
        $this->requireAdmin();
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
        } catch (ConflictException|ForbiddenException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsCuisineFormErrors(form: $exception->getMessage()));
        } catch (NotFoundException $exception) {
            $this->fail('/admin/cuisines', $exception->getMessage());
        }
    }

    // POST: Deletes one existing cuisine. //
    public function deleteCuisine(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->cmsCuisineService->deleteCuisine($id);
            $this->ok('/admin/cuisines', 'Cuisine deleted successfully.');
        } catch (NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->fail('/admin/cuisines', $exception->getMessage());
        }
    }

    // Renders the create-cuisine screen with the typed cuisine form viewmodel. //
    private function renderCreateForm(CmsCuisineFormInput $input, CmsCuisineFormErrors $errors): void
    {
        $this->view('admin/cuisines/create', [
            'viewModel' => CuisineFormViewModel::forCreate($input, $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-cuisine screen with the typed cuisine form viewmodel. //
    private function renderEditForm(int $id, CmsCuisineFormInput $input, CmsCuisineFormErrors $errors): void
    {
        $this->view('admin/cuisines/edit', [
            'viewModel' => CuisineFormViewModel::forEdit($id, $input, $errors),
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
