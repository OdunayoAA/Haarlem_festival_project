<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Story\IStoryService;
use App\ViewModels\Homepage\HomepagePageViewModel;
use App\ViewModels\Shared\ErrorViewModel;
use App\ViewModels\Story\StoryLandingPageViewModel;
use App\ViewModels\Story\StorySchedulePageViewModel;
use InvalidArgumentException;
use RuntimeException;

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
        } catch (RuntimeException $exception) {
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
                    'page' => $data->page,
                    'viewFolder' => 'story',
                    'title' => $viewModel->title,
                    'viewModel' => $viewModel,
                ]);

                return;
            }

            $page = $this->pageService->getPage($slug);
            $viewFolder = $this->resolveViewFolder($page->eventType);

            $this->view('Page/landing', [
                'page' => $page,
                'viewFolder' => $viewFolder,
            ]);
        } catch (RuntimeException $exception) {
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
        } catch (RuntimeException $exception) {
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
            $page = $this->pageService->getPage($slug);
            $viewFolder = $this->resolveViewFolder($page->eventType);

            $this->view('Page/detail', [
                'page' => $page,
                'viewFolder' => $viewFolder,
            ]);
        } catch (RuntimeException $exception) {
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

    // Resolves the shared page-section view folder for the selected event type.
    private function resolveViewFolder(?string $eventType): string
    {
        return match ($eventType) {
            'Yummy' => 'yummy',
            'Jazz' => 'jazz',
            'Dance' => 'dance',
            'Stories' => 'story',
            'History' => 'history',
            default => 'home',
        };
    }

    // Renders the shared public error page for page and schedule failures.
    private function renderError(RuntimeException $exception, string $notFoundTitle, string $errorTitle): void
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
