<?php

namespace App\Controllers\Admin;

use App\Enum\CmsPageType;
use App\Framework\Controller;
use App\Services\Cms\Page\CmsPageService;
use App\Services\Cms\Page\ICmsPageService;
use App\ViewModels\Admin\Pages\PageIndexViewModel;
use RuntimeException;

class PagesAdminController extends Controller
{
    private ICmsPageService $cmsPageService;

    public function __construct(?ICmsPageService $cmsPageService = null)
    {
        $this->cmsPageService = $cmsPageService ?? new CmsPageService();
    }

    public static function createDefault(): self
    {
        return new self(new CmsPageService());
    }

    // Loads the shared CMS page library for fixed and landing pages.
    public function index(): void
    {
        $this->admin();
        $selectedEventType = trim((string) ($_GET['event_type'] ?? ''));
        $selectedPageType = trim((string) ($_GET['page_type'] ?? CmsPageType::All->value));

        try {
            $pages = $this->cmsPageService->getPages();
            $viewModel = PageIndexViewModel::fromPages($pages, $selectedEventType, $selectedPageType);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $viewModel = PageIndexViewModel::empty($selectedEventType, $selectedPageType);
        }

        $this->view('admin/pages/index', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Deletes one shared CMS page and sends admin back to the page library.
    public function delete(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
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

            $this->cmsPageService->deletePage($id);
            $this->ok('/admin/pages', 'Page deleted successfully.');
        } catch (RuntimeException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }
    // Protects the shared CMS pages area so only admins can use it.
    private function admin(): void
    {
        $this->requireRole('admin');
    }
}
