<?php

namespace App\Controllers\Admin;

use App\Enum\CmsPageType;
use App\Framework\Controller;
use App\Services\Cms\CmsPageService;
use App\Services\Cms\ICmsPageService;
use App\ViewModels\Admin\Pages\PageListItemViewModel;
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
        $landingPageItems = [];
        $fixedPageItems = [];
        $csrfToken = $this->csrfToken();

        try {
            $pages = $this->cmsPageService->getPages();
            $pageItems = array_map(
                static fn($page): PageListItemViewModel => PageListItemViewModel::fromPage($page),
                array_filter(
                    $pages,
                    static fn($page): bool => $page->event_id === null
                )
            );

            $pageItems = array_values(array_filter(
                $pageItems,
                fn(PageListItemViewModel $page): bool => $this->matchesPageFilters(
                    $page,
                    $selectedEventType,
                    $selectedPageType,
                )
            ));

            foreach ($pageItems as $pageItem) {
                if ($pageItem->eventType !== '') {
                    $landingPageItems[] = $pageItem;
                    continue;
                }

                $fixedPageItems[] = $pageItem;
            }
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
        }

        $this->view('admin/pages/index', [
            'fixedPageItems' => $fixedPageItems,
            'landingPageItems' => $landingPageItems,
            'eventPageItems' => [],
            'csrfToken' => $csrfToken,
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

    // Applies the current admin page-library filters to one page card.
    private function matchesPageFilters(
        PageListItemViewModel $page,
        string $selectedEventType,
        string $selectedPageType,
    ): bool {
        if ($selectedEventType !== '' && strcasecmp($page->eventType, $selectedEventType) !== 0) {
            return false;
        }

        if ($selectedPageType !== '' && $selectedPageType !== CmsPageType::All->value && $page->pageType !== $selectedPageType) {
            return false;
        }

        return true;
    }

    // Protects the shared CMS pages area so only admins can use it.
    private function admin(): void
    {
        $this->requireRole('admin');
    }
}
