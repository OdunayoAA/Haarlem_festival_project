<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Home\INewHomepageService;
use App\Services\Home\NewHomepageService;

/** Simplified homepage renderer using raw page + sections. */
final class NewHomepageController extends Controller
{
    public static function createDefault(): self
    {
        return new self(NewHomepageService::createDefault());
    }

    public function __construct(private ?INewHomepageService $pageService = null)
    {
        $this->pageService = $pageService ?? NewHomepageService::createDefault();
    }

    public function index(): void
    {
        $page = $this->pageService->getPage('home');
        $sections = $this->pageService->getSortedSections($page->id);
        require __DIR__ . '/../Views/Home/Index.php';
    }
}
