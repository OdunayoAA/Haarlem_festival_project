<?php

namespace App\Controllers\Artist;

use App\Exceptions\NotFoundException;
use App\Framework\Controller;
use App\Services\Public\Dance\IDanceService;
use App\Services\Public\Dance\DanceService;
use App\ViewModels\Dance\DanceArtistDetailPageViewModel;
use App\ViewModels\Shared\ErrorViewModel;

final class ArtistController extends Controller
{
    public static function createDefault(): self
    {
        return new self(DanceService::createDefault());
    }

    public function __construct(private IDanceService $danceService) {}

    // Get: loads the public Dance artist detail page. //
    public function detail(array $params): void
    {
        $slug = trim((string) ($params['slug'] ?? ''));

        if ($slug === '') {
            $this->renderError('Artist not found.', 404, 'Artist not found');
            return;
        }

        try {
            $viewModel = DanceArtistDetailPageViewModel::fromData($this->danceService->getArtistDetailPage($slug));

            $this->view('dance/artist_detail', [
                'viewModel' => $viewModel,
            ]);
        } catch (NotFoundException $exception) {
            $this->renderError($exception->getMessage(), 404, 'Artist not found');
        }
    }

    // Renders the shared public error page for Dance artist failures. //
    private function renderError(string $message, int $statusCode, string $title): void
    {
        http_response_code($statusCode);

        $this->view('Shared/error', [
            'viewModel' => new ErrorViewModel(
                title: $title,
                message: $message,
                statusCode: $statusCode,
            ),
        ]);
    }
}
