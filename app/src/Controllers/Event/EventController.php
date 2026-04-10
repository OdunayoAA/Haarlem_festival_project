<?php

namespace App\Controllers\Event;

use App\Exceptions\NotFoundException;
use App\Framework\Controller;
use App\Services\Public\Page\IPageService;
use App\Services\Public\Page\PageService;
use App\ViewModels\Page\PublicPageViewModel;
use App\ViewModels\Shared\ErrorViewModel;
use InvalidArgumentException;

final class EventController extends Controller
{
    public static function createDefault(): self
    {
        return new self(PageService::createDefault());
    }

    public function __construct(private IPageService $pageService) {}

    // Get: renders one public event detail page through the shared page service and unified page viewmodel. //
    public function show(array $vars): void
    {
        $slug = trim((string) ($vars['slug'] ?? ''));

        if ($slug === '') {
            throw new InvalidArgumentException('Missing slug');
        }

        try {
            $this->view('Page/detail', [
                'viewModel' => PublicPageViewModel::forDetail($this->pageService->getEventDetailPage($slug)),
            ]);
        } catch (NotFoundException $exception) {
            $this->renderError($exception);
        }
    }

    // Renders the shared public error page for public event failures. //
    private function renderError(NotFoundException $exception): void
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
