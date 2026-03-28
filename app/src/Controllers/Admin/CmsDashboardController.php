<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Services\Cms\Artist\CmsArtistService;
use App\Services\Cms\Artist\ICmsArtistService;
use App\Services\Cms\Event\CmsEventService;
use App\Services\Cms\Event\ICmsEventService;
use App\Services\Cms\Page\CmsPageService;
use App\Services\Cms\Page\ICmsPageService;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use App\ViewModels\Admin\CmsDashboardViewModel;

final class CmsDashboardController extends Controller
{
    public function __construct(
        private ?ICmsPageService $cmsPageService = null,
        private ?IEventService $eventService = null,
        private ?ICmsEventService $cmsEventService = null,
        private ?ICmsArtistService $cmsArtistService = null,
    ) {
        $this->cmsPageService = $this->cmsPageService ?? new CmsPageService();
        $this->eventService = $this->eventService ?? new EventService();
        $this->cmsEventService = $this->cmsEventService ?? new CmsEventService();
        $this->cmsArtistService = $this->cmsArtistService ?? new CmsArtistService();
    }

    // Loads the shared CMS dashboard.
    public function index(array $vars = []): void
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
            count($this->cmsArtistService->getManagedArtists()),
        );

        $this->view('admin/cms/dashboard', [
            'viewModel' => $viewModel,
        ]);
    }
}

