<?php

namespace App\Controllers\Admin;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Controller;
use App\Models\Admin\Content\EditablePageState;
use App\Services\Admin\Homepage\HomepageAdminService;
use App\Services\Admin\Homepage\IHomepageAdminService;
use App\ViewModels\Admin\Homepage\HomepageAdminViewModel;

final class HomepageAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(HomepageAdminService::createDefault());
    }

    public function __construct(private IHomepageAdminService $service) {}

    // Get: Loads the fixed homepage landing editor. //
    public function edit(): void
    {
        $this->requireAdmin();

        try {
            $this->renderState($this->service->getPageState());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/cms', $exception->getMessage());
        }
    }

    // Post: Updates the fixed homepage landing sections. //
    public function update(): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->service->updatePage($_POST, $_FILES);
            $this->ok('/admin/homepage', 'Homepage updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $state = $this->service->getPageState()->withFormError($exception->getMessage());
            $this->renderState($state);
        }
    }

    // Loads the fixed homepage editor view. //
    private function renderState(EditablePageState $state): void
    {
        $this->view('admin/content/edit', [
            'viewModel' => HomepageAdminViewModel::fromState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
