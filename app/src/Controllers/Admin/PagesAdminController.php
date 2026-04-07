<?php

namespace App\Controllers\Admin;

use App\Enum\CmsPageType;
use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Framework\Controller;
use App\Exceptions\NotFoundException;
use App\Models\Cms\CmsPageEditorState;
use App\Services\Cms\Page\CmsPageEditorService;
use App\Services\Cms\Page\CmsPageService;
use App\Services\Cms\Page\ICmsPageEditorService;
use App\Services\Cms\Page\ICmsPageService;
use App\ViewModels\Admin\Pages\PageEditorViewModel;
use App\ViewModels\Admin\Pages\PageIndexViewModel;

final class PagesAdminController extends Controller
{
    public static function createDefault(): self
    {
        $cmsPageService = CmsPageService::createDefault();

        return new self(
            $cmsPageService,
            CmsPageEditorService::createDefault($cmsPageService),
        );
    }

    public function __construct(
        private ICmsPageService $cmsPageService,
        private ICmsPageEditorService $cmsPageEditorService,
    ) {}

    // GET: Loads the shared CMS page library for fixed and landing pages.
    public function showPages(): void
    {
        $this->requireAdmin();
        $selectedEventType = trim((string) ($_GET['event_type'] ?? ''));
        $selectedPageType = trim((string) ($_GET['page_type'] ?? CmsPageType::All->value));
        $viewModel = PageIndexViewModel::fromPages($this->cmsPageService->getPages(), $selectedEventType, $selectedPageType);
        $this->view('admin/pages/index', ['viewModel' => $viewModel, 'csrfToken' => $this->csrfToken()]);
    }

    // GET: Loads the aggregated page editor for one homepage or landing page.
    public function editPage(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $page = $this->cmsPageService->requireStandalonePage((int) ($vars['id'] ?? 0));
            $this->renderForm($this->cmsPageEditorService->getEditorState($page));
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    // POST: Updates one homepage or landing page through the aggregated page editor.
    public function updatePage(array $vars = []): void
    {
        $this->requireAdmin();
        $pageId = (int) ($vars['id'] ?? 0);
        $this->saveSubmittedState(
            fn(): CmsPageEditorState => $this->submittedState($pageId),
            function (CmsPageEditorState $state): void { $this->cmsPageEditorService->updateEditorState($state); },
            '/admin/pages/' . $pageId . '/edit',
            'Page updated successfully.',
        );
    }

    // POST: Deletes one shared CMS page and sends admin back to the page library.
    public function deletePage(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->cmsPageService->deleteStandalonePage((int) ($vars['id'] ?? 0));
            $this->ok('/admin/pages', 'Page deleted successfully.');
        } catch (NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    // Builds one submitted standalone page state from the shared CMS services.
    private function submittedState(int $pageId): CmsPageEditorState
    {
        $page = $this->cmsPageService->requireStandalonePage($pageId);
        return $this->cmsPageEditorService->getSubmittedEditorState($page, $_POST, $_FILES);
    }

    // Handles one submitted standalone page form with the shared CMS save flow.
    private function saveSubmittedState(callable $stateLoader, callable $saveAction, string $redirect, string $successMessage): void
    {
        $state = null;

        try {
            $this->requireCsrfToken();
            $state = $stateLoader();

            if ($state->hasErrors()) {
                $this->renderForm($state->withFormError('Please fix the highlighted page content fields.'));
                return;
            }

            $saveAction($state);
            $this->ok($redirect, $successMessage);
        } catch (NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->renderFailure($state, $exception->getMessage());
        }
    }

    // Renders the shared standalone page form screen with the typed page editor viewmodel.
    private function renderForm(CmsPageEditorState $state): void
    {
        $this->view('admin/pages/edit', [
            'viewModel' => PageEditorViewModel::fromFormState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Shows the save failure on the page form when a submitted state is available.
    private function renderFailure(?CmsPageEditorState $state, string $message): void
    {
        if ($state === null) {
            $this->fail('/admin/pages', $message);
            return;
        }

        $this->error($message);
        $this->renderForm($state->withFormError($message));
    }
}

