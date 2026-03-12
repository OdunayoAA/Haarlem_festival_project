<?php
// App/Controllers/YummyController.php
namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Page\PageService;

final class YummyController extends Controller
{
    public static function createDefault(): self
    {
        return new self(PageService::createDefault());
    }

    public function __construct(
        private ?IPageService $pageService = null
    )
    {
        $this->pageService = $pageService ?? PageService::createDefault();
    }

    public function homePage(array $vars = []): void
    {
        $page = $this->pageService->getPage('yummy');

        $this->view('Yummy/landing', [
            'page' => $page,
            'user' => $_SESSION['user'] ?? null,
        ]);
    }
}
