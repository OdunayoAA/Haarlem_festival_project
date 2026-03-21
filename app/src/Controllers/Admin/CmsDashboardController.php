<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Services\Cms\Artist\CmsArtistService;
use App\Services\Cms\Artist\ICmsArtistService;
use App\Repositories\EventType\EventTypeRepository;
use App\Repositories\EventType\IEventTypeRepository;
use App\Services\Cms\Page\CmsPageService;
use App\Services\Cms\Page\ICmsPageService;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use App\ViewModels\Admin\CmsDashboardViewModel;
use RuntimeException;

final class CmsDashboardController extends Controller
{
    public function __construct(
        private ?ICmsPageService $cmsPageService = null,
        private ?IEventService $eventService = null,
        private ?IEventTypeRepository $eventTypeRepository = null,
        private ?ICmsArtistService $cmsArtistService = null,
    ) {
        $this->cmsPageService = $this->cmsPageService ?? new CmsPageService();
        $this->eventService = $this->eventService ?? new EventService();
        $this->eventTypeRepository = $this->eventTypeRepository ?? new EventTypeRepository();
        $this->cmsArtistService = $this->cmsArtistService ?? new CmsArtistService();
    }

    // Loads the shared CMS dashboard.
    public function index(array $vars = []): void
    {
        $this->requireRole('admin');

        $selectedEventType = trim((string) ($_GET['event_type'] ?? ''));
        $selectedSectionType = trim((string) ($_GET['section_type'] ?? ''));

        try {
            $pages = $this->cmsPageService->getPages();
            $events = $this->eventService->findAll();
            $eventTypes = $this->eventTypeRepository->findAll();
            $viewModel = CmsDashboardViewModel::fromData(
                $pages,
                $events,
                $eventTypes,
                $selectedEventType,
                $selectedSectionType,
                count($this->cmsArtistService->getManagedArtists()),
            );

            $this->view('admin/cms/dashboard', [
                'viewModel' => $viewModel,
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/cms/dashboard', [
                'viewModel' => CmsDashboardViewModel::fromData([], [], [], $selectedEventType, $selectedSectionType, 0),
            ]);
        }
    }
}
