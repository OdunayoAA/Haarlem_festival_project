<?php

namespace App\Controllers;

use App\Exceptions\PageNotFoundException;
use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Story\IStoryService;
use App\ViewModels\Page\PublicPageViewModel;
use App\ViewModels\Shared\ErrorViewModel;
use App\ViewModels\Story\StoryDetailPageViewModel;
use InvalidArgumentException;

final class EventController extends Controller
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

    public function show(array $vars): void
    {
        $slug = trim((string) ($vars['slug'] ?? ''));

        if ($slug === '') {
            throw new InvalidArgumentException('Missing slug');
        }

        try {
            if ($this->isStoryRequest()) {
                $data = $this->storyService->getDetailPageDataBySlug($slug);
                $viewModel = StoryDetailPageViewModel::fromData($data);

                $this->view('Page/detail', [
                    'viewModel' => $viewModel,
                ]);

                return;
            }

            $this->view('Page/detail', [
                'viewModel' => PublicPageViewModel::forDetail($this->pageService->getPage($slug)),
            ]);
        } catch (PageNotFoundException $exception) {
            $this->renderError($exception);
        }
    }

    // Detects whether the current public detail request belongs to the Story route set.
    private function isStoryRequest(): bool
    {
        $uri = strtok($_SERVER['REQUEST_URI'] ?? '', '?') ?: '';

        return str_starts_with($uri, '/stories/');
    }

    // Builds the default shared page service used by the public detail controller.
    private static function defaultPageService(): IPageService
    {
        $serviceClass = 'App\\Services\\Page\\PageService';

        /** @var IPageService $service */
        $service = new $serviceClass();

        return $service;
    }

    // Builds the default Story service used by the public Story detail pages.
    private static function defaultStoryService(): IStoryService
    {
        $serviceClass = 'App\\Services\\Story\\StoryService';

        /** @var IStoryService $service */
        $service = new $serviceClass();

        return $service;
    }

    // Renders the shared public error page for public event failures.
    private function renderError(PageNotFoundException $exception): void
    {
        $message = $exception->getMessage();
        $statusCode = stripos($message, 'not found') !== false ? 404 : 500;

        http_response_code($statusCode);

        $this->view('Shared/error', [
            'viewModel' => new ErrorViewModel(
                title: $statusCode === 404 ? 'Event not found' : 'Unable to load event',
                message: $message,
                statusCode: $statusCode,
            ),
        ]);
    }
}
