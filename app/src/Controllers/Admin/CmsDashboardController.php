<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Services\Cms\Artist\ArtistFormLoader;
use App\Services\Cms\Artist\IArtistFormLoader;
use App\Services\Cms\Event\CmsEventService;
use App\Services\Cms\Event\ICmsEventService;
use App\Services\Cms\Page\CmsPageService;
use App\Services\Cms\Page\ICmsPageService;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use App\ViewModels\Admin\CmsDashboardViewModel;

final class CmsDashboardController extends Controller
{
    public static function createDefault(): self
    {
        return new self(
            CmsPageService::createDefault(),
            EventService::createDefault(),
            CmsEventService::createDefault(),
            ArtistFormLoader::createDefault(),
        );
    }

    public function __construct(
        private ICmsPageService $cmsPageService,
        private IEventService $eventService,
        private ICmsEventService $cmsEventService,
        private IArtistFormLoader $artistFormLoader,
    ) {}

    // GET: Loads the shared CMS dashboard.
    public function showDashboard(array $vars = []): void
    {
        $this->requireAdmin();
        $selectedEventType = trim((string) ($_GET['event_type'] ?? ''));
        $pages = $this->cmsPageService->getPages();
        $events = $this->eventService->findAll();
        $eventTypes = $this->cmsEventService->getEventFormOptions()->eventTypes;
        $viewModel = CmsDashboardViewModel::fromData(
            $pages,
            $events,
            $eventTypes,
            $selectedEventType,
            count($this->artistFormLoader->getManagedArtists()),
        );

        $this->view('admin/cms/dashboard', ['viewModel' => $viewModel]);
    }
}
