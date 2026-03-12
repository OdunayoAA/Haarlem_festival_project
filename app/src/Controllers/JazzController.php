<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Page\PageService;

final class JazzController extends Controller
{
    public static function createDefault(): self
    {
        return new self(PageService::createDefault());
    }

    public function __construct(private ?IPageService $pageService = null)
    {
        $this->pageService = $pageService ?? PageService::createDefault();
    }

    public function homePage(array $vars = []): void
    {
        $page = $this->pageService->getPage('jazz');

        $this->view('Jazz/landing', [
            'page' => $page,
            'user' => $_SESSION['user'] ?? null,
        ]);
    }
    
    public function detailPage(array $vars = []): void
    {
        $slug = $vars['slug'] ?? '';

        $page = $this->pageService->getPage($slug);

        $this->view('Jazz/detail', [
            'page' => $page,
            'user' => $_SESSION['user'] ?? null,
        ]);
    }
}