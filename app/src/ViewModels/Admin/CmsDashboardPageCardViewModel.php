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
        public readonly string $pageContentUrl,
        public readonly string $editLabel,
        public readonly string $contentLabel,
        public readonly bool $showContentAction,
        public readonly bool $isEventDetailPage,
    ) {}

    // Maps one shared page into a dashboard card without leaving that presentation logic in the controller.
    public static function fromPage(Page $page, ?Event $event): self
    {
        $isEventDetailPage = self::isEventDetailPage($page);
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
            title: trim((string) ($page->title ?? '')) !== '' ? (string) ($page->title ?? '') : 'Untitled Page',
            slug: trim((string) ($page->slug ?? '')) !== '' ? (string) ($page->slug ?? '') : 'no-slug',
            eventType: trim((string) $page->eventType),
            eventLabel: self::buildEventLabel($page, $event),
            pageKindLabel: self::pageKindLabel($page),
            sectionsCount: count($page->sections),
            sectionSummary: $sectionSummary,
            editUrl: self::buildEditUrl($page, $event),
            pageContentUrl: self::buildPageContentUrl($page),
            editLabel: self::buildEditLabel($page, $event),
            contentLabel: 'Edit Page',
            showContentAction: !$isEventDetailPage,
            isEventDetailPage: $isEventDetailPage,
        );
    }

    // Builds the dashboard page-kind label from the shared page record.
    private static function pageKindLabel(Page $page): string
    {
        return match ($page->pageDefinitionCode) {
            'fixed-home' => 'Homepage',
            'detail-dance-artist' => 'Dance Artist Detail',
            default => self::isEventDetailPage($page) ? 'Event Detail' : 'Landing Page',
        };
    }

    // Resolves whether the page belongs in the event-detail bucket shown on the dashboard.
    private static function isEventDetailPage(Page $page): bool
    {
        return str_starts_with($page->pageDefinitionCode, 'detail-');
    }

    // Builds the dashboard event label for the selected page card.
    private static function buildEventLabel(Page $page, ?Event $event): string
    {
        if ($page->pageDefinitionCode === 'detail-dance-artist') {
            return 'Dance artist detail page';
        }

        if ($event !== null) {
            return $event->title . ' (' . (int) ($event->id ?? 0) . ')';
        }

        return $page->eventType !== '' ? $page->eventType . ' landing page' : 'Fixed page';
    }

    // Builds the primary dashboard edit URL for the selected page card.
    private static function buildEditUrl(Page $page, ?Event $event): string
    {
        if ($page->pageDefinitionCode === 'detail-dance-artist') {
            return '/admin/artists';
        }

        if (self::isEventDetailPage($page) && $event !== null) {
            return '/admin/events/' . (int) ($event->id ?? 0) . '/edit';
        }

        return self::buildPageContentUrl($page);
    }

    // Builds the primary dashboard edit label for the selected page card.
    private static function buildEditLabel(Page $page, ?Event $event): string
    {
        if ($page->pageDefinitionCode === 'detail-dance-artist') {
            return 'Manage Dance Artists';
        }

        return self::isEventDetailPage($page) && $event !== null
            ? 'Edit Event'
            : 'Edit Page';
    }

    // Builds the shared admin content URL used for the selected page card.
    private static function buildPageContentUrl(Page $page): string
    {
        return '/admin/pages/' . (int) ($page->id ?? 0) . '/edit';
    }
}
