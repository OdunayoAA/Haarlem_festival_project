<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Page\PageService;

/**
 * PageController
 *
 * Single controller for all pages — home, yummy, jazz, restaurant detail,
 * artist detail, stories, dance, history.
 *
 * Flow:
 *   1. Resolve slug from route vars (or default to 'home')
 *   2. PageService::getPage() resolves page + sections + enriched data
 *   3. Render the right view folder based on event_type
 *   4. Each view loops sections and includes the matching section partial
 */
final class PageController extends Controller
{
    public static function createDefault(): self
    {
        return new self(PageService::createDefault());
    }

    public function __construct(private ?IPageService $pageService = null)
    {
        $this->pageService = $pageService ?? PageService::createDefault();
    }

    // -------------------------------------------------------------------------
    // Home  →  /
    // -------------------------------------------------------------------------

    public function home(array $vars = []): void
    {
        $page = $this->pageService->getPage('home');
        // Use lowercase view folder to match the actual directory names
        $this->view('home/Index', [
            'page'       => $page,
            'viewFolder' => 'home',
        ]);
    }

    // -------------------------------------------------------------------------
    // Overview pages  →  /yummy  /jazz  /stories  /dance  /history
    // -------------------------------------------------------------------------

    public function overview(array $vars): void
    {
        $slug = $vars['slug'] ?? null;
        if (!$slug) {
            throw new \InvalidArgumentException('Missing slug parameter');
        }

        $slug = trim($slug);

        $page       = $this->pageService->getPage($slug);
        $viewFolder = $this->resolveViewFolder($page->eventType);

        $this->view('Page/landing', [
            'page'       => $page,
            'viewFolder' => $viewFolder,
        ]);
    }

    // -------------------------------------------------------------------------
    // Detail pages  →  /yummy/ratatouille  /jazz/gare-du-nord  etc.
    // -------------------------------------------------------------------------

    public function detail(array $vars): void
    {
        $slug = $vars['slug'] ?? null;
        if (!$slug) {
            throw new \InvalidArgumentException('Missing slug');
        }

        $page       = $this->pageService->getPage($slug);
        $viewFolder = $this->resolveViewFolder($page->eventType);

        $this->view('Page/detail', [
            'page'       => $page,
            'viewFolder' => $viewFolder,
        ]);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Maps event_type name to its Views subfolder.
     * Keeps views organised even if event type names don't match folder names.
     */
    private function resolveViewFolder(?string $eventType): string
    {
        return match ($eventType) {
            'Yummy'   => 'yummy',
            'Jazz'    => 'jazz',
            'Dance'   => 'dance',
            'Stories' => 'story',
            'History' => 'history',
            default   => 'home',
        };
    }
}
