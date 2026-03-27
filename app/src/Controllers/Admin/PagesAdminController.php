<?php

namespace App\Controllers\Admin;

use App\Enum\CmsPageType;
use App\Exceptions\CmsPageException;
use App\Framework\Controller;
use App\Models\Page;
use App\Services\Cms\Page\CmsPageEditorService;
use App\Services\Cms\Page\ICmsPageEditorService;
use App\Services\Cms\Page\CmsPageService;
use App\Services\Cms\Page\ICmsPageService;
use App\ViewModels\Admin\Pages\PageIndexViewModel;
use App\ViewModels\Admin\Pages\PageEditorViewModel;

class PagesAdminController extends Controller
{
    public function __construct(
        private ?ICmsPageService $cmsPageService = null,
        private ?ICmsPageEditorService $cmsPageEditorService = null,
    ) {
        $this->cmsPageService = $cmsPageService ?? new CmsPageService();
        $this->cmsPageEditorService = $this->cmsPageEditorService ?? new CmsPageEditorService($this->cmsPageService);
    }

    public static function createDefault(): self
    {
        $cmsPageService = new CmsPageService();

        return new self($cmsPageService, new CmsPageEditorService($cmsPageService));
    }

    // Loads the shared CMS page library for fixed and landing pages.
    public function index(): void
    {
        $this->requireAdmin();
        $selectedEventType = trim((string) ($_GET['event_type'] ?? ''));
        $selectedPageType = trim((string) ($_GET['page_type'] ?? CmsPageType::All->value));
        $pages = $this->cmsPageService->getPages();
        $viewModel = PageIndexViewModel::fromPages($pages, $selectedEventType, $selectedPageType);

        $this->view('admin/pages/index', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Loads the aggregated page editor for one homepage or landing page.
    public function edit(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $page = $this->requireStandalonePage((int) ($vars['id'] ?? 0));
            $viewModel = PageEditorViewModel::fromPage($page, $this->cmsPageEditorService->buildPageBlocks($page));

            $this->view('admin/pages/edit', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (CmsPageException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    // Updates one homepage or landing page through the aggregated page editor.
    public function update(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $page = $this->requireStandalonePage((int) ($vars['id'] ?? 0));
            $blockStates = $this->cmsPageEditorService->buildSubmittedPageBlocks($page, $_POST, $_FILES);

            if ($this->cmsPageEditorService->hasErrors($blockStates)) {
                $this->view('admin/pages/edit', [
                    'viewModel' => PageEditorViewModel::fromPage($page, $blockStates, 'Please fix the highlighted page content fields.'),
                    'csrfToken' => $this->csrfToken(),
                ]);
                return;
            }

            $this->cmsPageEditorService->syncPageBlocks($page, $blockStates);
            $this->ok('/admin/pages/' . (int) ($page->id ?? 0) . '/edit', 'Page updated successfully.');
        } catch (CmsPageException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    // Deletes one shared CMS page and sends admin back to the page library.
    public function delete(array $vars = []): void
    {
        $this->requireAdmin();

        $id = (int) ($vars['id'] ?? 0);

        $this->requireCsrfToken();
        $page = $this->cmsPageService->getPageById($id);

        if ($page === null) {
            $this->fail('/admin/pages', 'Page not found.');
            return;
        }

        if ($page->event_id !== null) {
            $this->fail('/admin/events/' . (int) $page->event_id . '/edit', 'Event detail pages are managed through the shared event CMS.');
            return;
        }

        if ($page->pageDefinitionCode === 'fixed-home') {
            $this->fail('/admin/pages/' . (int) ($page->id ?? 0) . '/edit', 'The homepage is fixed and can only be edited.');
            return;
        }

        $this->cmsPageService->deletePage($id);
        $this->ok('/admin/pages', 'Page deleted successfully.');
    }

    // Loads one homepage or landing page and blocks event detail pages from this CMS flow.
    private function requireStandalonePage(int $id): Page
    {
        $page = $this->cmsPageService->getPageById($id);

        if ($page === null) {
            throw new CmsPageException('The selected page could not be found.');
        }

        if ($page->event_id !== null) {
            throw new CmsPageException('Event detail pages are managed through the shared event CMS.');
        }

        return $page;
    }
}
