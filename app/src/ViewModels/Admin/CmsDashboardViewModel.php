<?php

namespace App\ViewModels\Admin;

use App\Models\Admin\Dashboard\AdminDashboardState;

final class CmsDashboardViewModel
{
    public function __construct(
        public readonly int $totalPages,
        public readonly int $landingPagesCount,
        public readonly int $eventPagesCount,
        public readonly int $totalSections,
        public readonly int $totalArtists,
        public readonly array $eventTypeFilterOptions,
        public readonly array $landingCards,
        public readonly array $eventCards,
        public readonly string $title = 'CMS Dashboard - Haarlem Festival',
        public readonly string $css = '/css/admin/cms-dashboard.css',
    ) {}

    // Builds the dashboard viewmodel from the new DB-backed dashboard state. //
    public static function fromState(AdminDashboardState $state): self
    {
        return new self(
            totalPages: $state->totalPages,
            landingPagesCount: $state->landingPagesCount,
            eventPagesCount: $state->eventPagesCount,
            totalSections: $state->totalSections,
            totalArtists: $state->totalArtists,
            eventTypeFilterOptions: self::eventTypeFilterOptions(),
            landingCards: self::landingCards(),
            eventCards: self::eventCards(),
        );
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    private static function eventTypeFilterOptions(): array
    {
        return [
            new AdminSelectOptionViewModel('all', 'All event types', true),
            new AdminSelectOptionViewModel('jazz', 'Jazz'),
            new AdminSelectOptionViewModel('story', 'Story'),
            new AdminSelectOptionViewModel('yummy', 'Yummy'),
            new AdminSelectOptionViewModel('history', 'History'),
            new AdminSelectOptionViewModel('dance', 'Dance'),
        ];
    }

    /**
     * @return CmsDashboardEventCardViewModel[]
     */
    private static function landingCards(): array
    {
        return [
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'all',
                kind: 'Homepage',
                badge: 'Fixed',
                title: 'Homepage',
                slug: '/',
                meta: 'Edit the real homepage sections shown on the public site.',
                useDetailStyle: false,
                actions: [new AdminLinkActionViewModel('/admin/homepage', 'Edit Homepage', 'btn btn-dark')],
            ),
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'jazz',
                kind: 'Jazz',
                badge: 'Landing',
                title: 'Jazz',
                slug: '/jazz',
                meta: 'Edit the real Jazz landing sections shown on the public site.',
                actions: [new AdminLinkActionViewModel('/admin/jazz', 'Edit Landing', 'btn btn-dark')],
            ),
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'story',
                kind: 'Story',
                badge: 'Landing',
                title: 'Story',
                slug: '/stories',
                meta: 'Edit the real Story landing sections shown on the public site.',
                actions: [new AdminLinkActionViewModel('/admin/story', 'Edit Landing', 'btn btn-dark')],
            ),
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'yummy',
                kind: 'Yummy',
                badge: 'Landing',
                title: 'Yummy',
                slug: '/yummy',
                meta: 'Edit the real Yummy landing sections shown on the public site.',
                actions: [new AdminLinkActionViewModel('/admin/yummy', 'Edit Landing', 'btn btn-dark')],
            ),
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'history',
                kind: 'History',
                badge: 'Landing',
                title: 'History',
                slug: '/history',
                meta: 'Edit the real History landing sections shown on the public site.',
                actions: [new AdminLinkActionViewModel('/admin/history', 'Edit Landing', 'btn btn-dark')],
            ),
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'dance',
                kind: 'Dance',
                badge: 'Landing',
                title: 'Dance',
                slug: '/dance',
                meta: 'Edit the real Dance landing sections shown on the public site.',
                actions: [new AdminLinkActionViewModel('/admin/dance', 'Edit Landing', 'btn btn-dark')],
            ),
        ];
    }

    /**
     * @return CmsDashboardEventCardViewModel[]
     */
    private static function eventCards(): array
    {
        return [
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'jazz',
                kind: 'Jazz',
                badge: 'Events',
                title: 'Jazz Events',
                slug: '/admin/jazz/events',
                meta: 'Create Jazz events and edit the fixed Jazz detail pages they own.',
                actions: [new AdminLinkActionViewModel('/admin/jazz/events', 'Manage Jazz Events', 'btn btn-dark')],
            ),
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'story',
                kind: 'Story',
                badge: 'Events',
                title: 'Story Events',
                slug: '/admin/story/events',
                meta: 'Create Story events and edit the real Story detail content shown on the public page.',
                actions: [new AdminLinkActionViewModel('/admin/story/events', 'Manage Story Events', 'btn btn-dark')],
            ),
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'yummy',
                kind: 'Yummy',
                badge: 'Events',
                title: 'Yummy Events',
                slug: '/admin/yummy/events',
                meta: 'Create Yummy events and edit the fixed Yummy detail pages they own.',
                actions: [new AdminLinkActionViewModel('/admin/yummy/events', 'Manage Yummy Events', 'btn btn-dark')],
            ),
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'history',
                kind: 'History',
                badge: 'Events',
                title: 'History Events',
                slug: '/admin/history/events',
                meta: 'Create History events and edit the fixed History detail pages they own.',
                actions: [new AdminLinkActionViewModel('/admin/history/events', 'Manage History Events', 'btn btn-dark')],
            ),
            new CmsDashboardEventCardViewModel(
                eventTypeKey: 'dance',
                kind: 'Dance',
                badge: 'Events',
                title: 'Dance',
                slug: '/admin/dance/events',
                meta: 'Manage Dance events and the separate Dance artist library from one place.',
                actions: [
                    new AdminLinkActionViewModel('/admin/dance/events', 'Manage Dance Events', 'btn btn-dark'),
                    new AdminLinkActionViewModel('/admin/dance/artists', 'Manage Dance Artists', 'btn btn-outline-dark'),
                ],
            ),
        ];
    }
}
