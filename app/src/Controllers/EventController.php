<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Story\IStoryService;
use App\ViewModels\Shared\ErrorViewModel;
use App\ViewModels\Story\StoryDetailPageViewModel;
use InvalidArgumentException;
use RuntimeException;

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
                    'page' => $data->page,
                    'viewFolder' => 'story',
                    'title' => $viewModel->title,
                    'viewModel' => $viewModel,
                ]);

                return;
            }

            $page = $this->pageService->getPage($slug);

            // Ensure Yummy detail pages get the Yummy view folder/CSS even if eventType is missing.
            $uri = strtok($_SERVER['REQUEST_URI'] ?? '', '?') ?: '';
            $viewFolder = str_starts_with($uri, '/yummy/')
                ? 'yummy'
                : $this->resolveViewFolder($page->eventType);

            $this->view('Page/detail', [
                'page' => $page,
                'viewFolder' => $viewFolder,
            ]);
        } catch (RuntimeException $exception) {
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

    // Renders the shared public error page for public event failures.
    private function renderError(RuntimeException $exception): void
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