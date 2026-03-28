<?php

namespace App\Controllers;

use App\Exceptions\PageNotFoundException;
use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Story\IStoryService;
use App\ViewModels\Homepage\HomepagePageViewModel;
use App\ViewModels\Page\PublicPageViewModel;
use App\ViewModels\Shared\ErrorViewModel;
use App\ViewModels\Story\StoryLandingPageViewModel;
use App\ViewModels\Story\StorySchedulePageViewModel;
use InvalidArgumentException;

final class PageController extends Controller
{
    public static function createDefault(): self
    {
        return new self(self::defaultPageService(), self::defaultStoryService());
    }

    public function __construct(
        private ?IPageService $pageService = null,
        private ?IStoryService $storyService = null,
    ) {
        $this->pageService = $pageService ?? self::defaultPageService();
        $this->storyService = $storyService ?? self::defaultStoryService();
    }

    public function home(array $vars = []): void
    {
        try {
            $viewModel = HomepagePageViewModel::fromPage($this->pageService->getPage('home'));

            $this->view('Home/Index', [
                'viewModel' => $viewModel,
            ]);
        } catch (PageNotFoundException $exception) {
            $this->renderError($exception, 'Homepage not found', 'Unable to load homepage');
        }
    }

    public function overview(array $vars): void
    {
        $slug = trim((string) ($vars['slug'] ?? ''));

        if ($slug === '') {
            throw new InvalidArgumentException('Missing slug parameter');
        }

        try {
            if ($slug === 'stories') {
                $data = $this->storyService->getLandingPageData();
                $viewModel = StoryLandingPageViewModel::fromData($data);

                $this->view('Page/landing', [
                    'viewModel' => $viewModel,
                ]);

                return;
            }

            $this->view('Page/landing', [
                'viewModel' => PublicPageViewModel::forLanding($this->pageService->getPage($slug)),
            ]);
        } catch (PageNotFoundException $exception) {
            $this->renderError($exception, 'Page not found', 'Unable to load page');
        }
    }

    public function schedule(array $vars = []): void
    {
        try {
            $viewModel = StorySchedulePageViewModel::fromData($this->storyService->getSchedulePageData());

            $this->view('story/schedule', [
                'viewModel' => $viewModel,
            ]);
        } catch (PageNotFoundException $exception) {
            $this->renderError($exception, 'Story schedule not found', 'Unable to load story schedule');
        }
    }

    public function detail(array $vars): void
    {
        $slug = trim((string) ($vars['slug'] ?? ''));

        if ($slug === '') {
            throw new InvalidArgumentException('Missing slug');
        }

        try {
            $this->view('Page/detail', [
                'viewModel' => PublicPageViewModel::forDetail($this->pageService->getPage($slug)),
            ]);
        } catch (PageNotFoundException $exception) {
            $this->renderError($exception, 'Page not found', 'Unable to load page');
        }
    }

    // Builds the default shared page service used by the public controllers.
    private static function defaultPageService(): IPageService
    {
        $serviceClass = 'App\\Services\\Page\\PageService';

        /** @var IPageService $service */
        $service = new $serviceClass();

        return $service;
    }

    // Builds the default Story service used by the public Story pages.
    private static function defaultStoryService(): IStoryService
    {
        $serviceClass = 'App\\Services\\Story\\StoryService';

        /** @var IStoryService $service */
        $service = new $serviceClass();

        return $service;
    }

    // Renders the shared public error page for page and schedule failures.
    private function renderError(PageNotFoundException $exception, string $notFoundTitle, string $errorTitle): void
    {
        $message = $exception->getMessage();
        $statusCode = stripos($message, 'not found') !== false ? 404 : 500;

        http_response_code($statusCode);

        $this->view('Shared/error', [
            'viewModel' => new ErrorViewModel(
                title: $statusCode === 404 ? $notFoundTitle : $errorTitle,
                message: $message,
                statusCode: $statusCode,
            ),
        ]);
    }

    public function underConstruction(array $vars = []): void
    {
        $this->view('Shared/under-construction');
    }
}
