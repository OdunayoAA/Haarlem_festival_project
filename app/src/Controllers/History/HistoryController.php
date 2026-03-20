<?php

namespace App\Controllers\History;

use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Page\PageService;

final class HistoryController extends Controller
{

    public static function createDefault(): self
    {
        return new self(PageService::createDefault());
    }

    public function __construct(
        private ?IPageService $pageService = null
    ) {
        $this->pageService = $pageService ?? PageService::createDefault();
    }

    /**
     * Landing page — /history
     */
    public function index(array $vars = []): void
    {
        $page = $this->pageService->getPage('history');

        $this->view('History/index', [
            'page' => $page,
            'user' => $_SESSION['user'] ?? null,
        ]);
    }

    /**
     * Detail page — /history/{slug}
     */
    public function detail(array $vars = []): void
    {
        $slug = $vars['slug'] ?? '';

        // The two fully designed locations
        $available = [
            'church-of-st-bavo',
            'molen-de-adriaan',
        ];

        if (!in_array($slug, $available)) {
            $this->view('History/under-construction', [
                'user' => $_SESSION['user'] ?? null,
            ]);
            return;
        }

        $page = $this->pageService->getPage($slug);

        $this->view('History/detail', [
            'page' => $page,
            'user' => $_SESSION['user'] ?? null,
        ]);
    }
}