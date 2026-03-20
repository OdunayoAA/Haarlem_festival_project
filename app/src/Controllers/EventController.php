<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Page\IPageService;
use App\Services\Page\PageService;
use App\Services\Story\IStoryService;
use App\Services\Story\StoryService;
use App\ViewModels\Shared\ErrorViewModel;
use App\ViewModels\Story\StoryDetailPageViewModel;
use InvalidArgumentException;
use RuntimeException;

final class EventController extends Controller
{
    public static function createDefault(): self
    {
        return new self(PageService::createDefault(), new StoryService());
    }

    public function __construct(
        private ?IPageService $pageService = null,
        private ?IStoryService $storyService = null,
    ) {
        $this->pageService = $pageService ?? PageService::createDefault();
        $this->storyService = $storyService ?? new StoryService();
    }

    public function show(array $vars): void
    {
        $slug = trim((string) ($vars['slug'] ?? ''));

        if ($slug === '') {
            throw new InvalidArgumentException('Missing slug');
        }

        try {
            if ($this->isStoryRequest()) {
                $viewModel = StoryDetailPageViewModel::fromData(
                    $this->storyService->getDetailPageDataBySlug($slug)
                );

                $this->view('story/detail', [
                    'viewModel' => $viewModel,
                ]);

                return;
            }

            $page = $this->pageService->getPage($slug);
            $viewFolder = $this->resolveViewFolder($page->eventType);

            $this->view('Page/detail', [
                'page' => $page,
                'viewFolder' => $viewFolder,
            ]);
        } catch (RuntimeException $exception) {
            $this->renderError($exception);
        }
    }

    private function isStoryRequest(): bool
    {
        $uri = strtok($_SERVER['REQUEST_URI'] ?? '', '?') ?: '';

        return str_starts_with($uri, '/stories/');
    }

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
