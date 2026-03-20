<?php

namespace App\ViewModels\Admin;

use App\Enum\SectionType;
use App\Models\Event;
use App\Models\Page;

final class CmsDashboardPageCardViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $eventType,
        public readonly string $eventLabel,
        public readonly string $pageKindLabel,
        public readonly int $sectionsCount,
        public readonly string $sectionSummary,
        public readonly string $editUrl,
        public readonly string $sectionsUrl,
        public readonly bool $isEventDetailPage,
    ) {}

    // Maps one shared page into a dashboard card without leaving that presentation logic in the controller.
    public static function fromPage(Page $page, ?Event $event): self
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

        return new self(
            id: (int) ($page->id ?? 0),
            title: trim((string) ($page->title ?? '')) !== '' ? (string) $page->title : 'Untitled Page',
            slug: trim((string) ($page->slug ?? '')) !== '' ? (string) $page->slug : 'no-slug',
            eventType: trim((string) $page->eventType),
            eventLabel: $event !== null
                ? $event->title . ' (' . (int) $event->id . ')'
                : ($page->eventType !== '' ? $page->eventType . ' landing page' : 'Fixed page'),
            pageKindLabel: self::pageKindLabel($page),
            sectionsCount: count($page->sections),
            sectionSummary: $sectionSummary,
            editUrl: $isEventDetailPage && $event !== null
                ? '/admin/events/' . (int) $event->id . '/edit'
                : '/admin/pages/' . (int) $page->id . '/sections',
            sectionsUrl: '/admin/pages/' . (int) $page->id . '/sections',
            isEventDetailPage: $isEventDetailPage,
        );
    }

    // Builds the dashboard page-kind label from the shared page record.
    private static function pageKindLabel(Page $page): string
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
}
