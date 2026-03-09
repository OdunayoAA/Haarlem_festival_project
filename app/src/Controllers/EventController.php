<?php

namespace App\Controllers;

use App\Services\Page\IPageService;
use App\Services\Page\PageService;

class EventController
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

        // Use exact folder name (views use capitalized event names)
        $viewFolder = $page->eventType;

        $this->render("$viewFolder/show", ['page' => $page]);
    }

    private function render(string $view, array $data): void
    {
        extract($data);
        require __DIR__ . "/../Views/$view.php";
    }
}
