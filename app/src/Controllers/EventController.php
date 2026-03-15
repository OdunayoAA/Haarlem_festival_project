<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Page\PageService;

class EventController extends Controller
{
    public static function createDefault(): self
    {
        return new self(PageService::createDefault());
    }

    public function __construct(private ?IPageService $pageService = null)
    {
        $this->pageService = $pageService ?? PageService::createDefault();
    }

    // /yummy/new-vegas   → slug = 'new-vegas'
    // /yummy/ratatouille → slug = 'ratatouille'
    public function show(array $vars): void
    {
        $slug = $vars['slug'] ?? null;
        if (!$slug) {
            throw new \InvalidArgumentException('Missing slug');
        }

        $page = $this->pageService->getPage($slug);
        $viewFolder = $this->resolveViewFolder($page->eventType);

        $this->view('Page/detail', [
            'page'       => $page,
            'viewFolder' => $viewFolder,
        ]);
    }

    /**
     * Maps event_type name to its Views subfolder.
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
