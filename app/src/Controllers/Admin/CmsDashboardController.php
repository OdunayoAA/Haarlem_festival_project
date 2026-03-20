<?php

namespace App\Controllers\Admin;

use App\Enum\EventType;
use App\Enum\SectionType;
use App\Framework\Controller;
use App\Models\Event;
use App\Models\Page;
use App\Services\Cms\CmsPageService;
use App\Services\Cms\ICmsPageService;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use App\ViewModels\Admin\AdminSelectOptionViewModel;
use App\ViewModels\Admin\CmsDashboardPageCardViewModel;
use App\ViewModels\Admin\CmsDashboardViewModel;
use RuntimeException;

final class CmsDashboardController extends Controller
{
    public function __construct(
        private ?ICmsPageService $cmsPageService = null,
        private ?IEventService $eventService = null,
    ) {
        $this->cmsPageService = $this->cmsPageService ?? new CmsPageService();
        $this->eventService = $this->eventService ?? new EventService();
    }

    public function index(array $vars = []): void
    {
        $this->requireRole('admin');

        $selectedEventType = trim((string) ($_GET['event_type'] ?? ''));
        $selectedSectionType = trim((string) ($_GET['section_type'] ?? ''));

        try {
            $pages = $this->cmsPageService->getPages();
            $eventsById = $this->eventsById();
            $viewModel = $this->buildViewModel(
                $pages,
                $eventsById,
                $selectedEventType,
                $selectedSectionType,
            );

            $this->view('admin/cms/dashboard', [
                'viewModel' => $viewModel,
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/cms/dashboard', [
                'viewModel' => new CmsDashboardViewModel(
                    eventTypeOptions: $this->eventTypeOptions($selectedEventType),
                    sectionTypeOptions: $this->sectionTypeOptions($selectedSectionType),
                    landingPages: [],
                    eventPages: [],
                    totalPages: 0,
                    landingPagesCount: 0,
                    eventPagesCount: 0,
                    totalSections: 0,
                    selectedEventType: $selectedEventType,
                    selectedSectionType: $selectedSectionType,
                ),
            ]);
        }
    }

    /**
     * @param Page[] $pages
     * @param array<int, Event> $eventsById
     */
    private function buildViewModel(
        array $pages,
        array $eventsById,
        string $selectedEventType,
        string $selectedSectionType,
    ): CmsDashboardViewModel {
        $filteredPages = array_values(array_filter(
            $pages,
            fn(Page $page): bool => $this->matchesFilters($page, $selectedEventType, $selectedSectionType)
        ));

        $cards = array_map(
            fn(Page $page): CmsDashboardPageCardViewModel => $this->mapPageCard(
                $page,
                $page->event_id !== null ? ($eventsById[$page->event_id] ?? null) : null
            ),
            $filteredPages
        );

        $landingPages = array_values(array_filter(
            $cards,
            static fn(CmsDashboardPageCardViewModel $card): bool => !$card->isEventDetailPage
        ));
        $eventPages = array_values(array_filter(
            $cards,
            static fn(CmsDashboardPageCardViewModel $card): bool => $card->isEventDetailPage
        ));

        return new CmsDashboardViewModel(
            eventTypeOptions: $this->eventTypeOptions($selectedEventType),
            sectionTypeOptions: $this->sectionTypeOptions($selectedSectionType),
            landingPages: $landingPages,
            eventPages: $eventPages,
            totalPages: count($filteredPages),
            landingPagesCount: count($landingPages),
            eventPagesCount: count($eventPages),
            totalSections: array_sum(array_map(
                static fn(Page $page): int => count($page->sections),
                $filteredPages
            )),
            selectedEventType: $selectedEventType,
            selectedSectionType: $selectedSectionType,
        );
    }

    /**
     * @return array<int, Event>
     */
    private function eventsById(): array
    {
        $events = $this->eventService->findAll();
        $mapped = [];

        foreach ($events as $event) {
            if ($event->id !== null) {
                $mapped[$event->id] = $event;
            }
        }

        return $mapped;
    }

    private function matchesFilters(Page $page, string $selectedEventType, string $selectedSectionType): bool
    {
        if ($selectedEventType !== '' && strcasecmp($page->eventType, $selectedEventType) !== 0) {
            return false;
        }

        if ($selectedSectionType !== '') {
            foreach ($page->sections as $section) {
                if ($section->sectionType === $selectedSectionType) {
                    return true;
                }
            }

            return false;
        }

        return true;
    }

    private function mapPageCard(Page $page, ?Event $event): CmsDashboardPageCardViewModel
    {
        $isEventDetailPage = $page->event_id !== null;
        $sectionLabels = [];

        foreach (array_slice($page->sections, 0, 3) as $section) {
            $enum = SectionType::tryFrom($section->sectionType);
            $sectionLabels[] = $enum?->label() ?? ucwords(str_replace('_', ' ', $section->sectionType));
        }

        $sectionSummary = $sectionLabels === []
            ? 'No sections yet'
            : implode(' | ', $sectionLabels);

        return new CmsDashboardPageCardViewModel(
            id: $page->id ?? 0,
            title: trim((string) ($page->title ?? '')) !== '' ? (string) $page->title : 'Untitled Page',
            slug: trim((string) ($page->slug ?? '')) !== '' ? (string) $page->slug : 'no-slug',
            eventType: trim((string) $page->eventType),
            eventLabel: $event !== null
                ? $event->title . ' (#' . (int) $event->id . ')'
                : ($page->eventType !== '' ? $page->eventType . ' landing page' : 'Fixed page'),
            pageKindLabel: $this->pageKindLabel($page),
            sectionsCount: count($page->sections),
            sectionSummary: $sectionSummary,
            editUrl: '/admin/pages/' . (int) $page->id . '/edit',
            sectionsUrl: '/admin/pages/' . (int) $page->id . '/sections',
            isEventDetailPage: $isEventDetailPage,
        );
    }

    private function pageKindLabel(Page $page): string
    {
        if (($page->slug ?? '') === 'home') {
            return 'Homepage';
        }

        if ($page->event_id !== null) {
            return 'Event Detail';
        }

        if ($page->eventType !== '') {
            return 'Landing Page';
        }

        return 'Fixed Page';
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    private function eventTypeOptions(string $selectedEventType): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'All event types', $selectedEventType === ''),
        ];

        foreach (EventType::cases() as $eventType) {
            $options[] = new AdminSelectOptionViewModel(
                value: $eventType->value,
                label: $eventType->label(),
                selected: strcasecmp($selectedEventType, $eventType->value) === 0,
            );
        }

        return $options;
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    private function sectionTypeOptions(string $selectedSectionType): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'All section types', $selectedSectionType === ''),
        ];

        foreach (SectionType::cases() as $sectionType) {
            $options[] = new AdminSelectOptionViewModel(
                value: $sectionType->value,
                label: $sectionType->label(),
                selected: $selectedSectionType === $sectionType->value,
            );
        }

        return $options;
    }
}
