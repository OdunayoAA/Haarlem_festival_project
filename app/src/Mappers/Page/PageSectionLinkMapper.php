<?php

namespace App\Mappers\Page;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Page\StoryDetailHeroContent;
use App\Models\Page\StoryDetailMediaScheduleContent;
use App\Models\Page\StoryLandingCardsContent;
use App\Models\Page\StoryLandingInfoContent;

final class PageSectionLinkMapper
{
    // This resolves one public section button URL and keeps external CMS links untouched.
    public function mapSectionButtonUrl(Page $page, PageSection $section): ?string
    {
        return $this->preferredUrl($section->buttonUrl, $this->internalSectionButtonUrl($page, $section));
    }

    // This resolves one festival-pass CTA URL and keeps external CMS links untouched.
    public function mapFestivalPassButtonUrl(int $eventId, ?string $buttonUrl): string
    {
        return $this->preferredUrl($buttonUrl, $this->eventCartUrl($eventId)) ?? $this->eventCartUrl($eventId);
    }

    // This resolves the internal Story content links that should come from live page data.
    public function mapStoryContentModel(Page $page, PageSection $section, mixed $contentModel): mixed
    {
        if ($contentModel instanceof StoryLandingInfoContent) {
            $contentModel->buttonHref = $this->preferredUrl($contentModel->buttonHref, '/stories/schedule') ?? '';
        }

        if ($contentModel instanceof StoryLandingCardsContent) {
            $contentModel->bottomCtaButtonHref = $this->preferredUrl($contentModel->bottomCtaButtonHref, '/yummy') ?? '';
        }

        if ($contentModel instanceof StoryDetailHeroContent) {
            $contentModel->backHref = $this->preferredUrl($contentModel->backHref, '/stories') ?? '';
            $contentModel->reserveHref = $this->preferredUrl($contentModel->reserveHref, $this->eventCartUrl($this->storyEventId($page, $section))) ?? '';
        }

        if ($contentModel instanceof StoryDetailMediaScheduleContent) {
            $contentModel->scheduleActionHref = $this->preferredUrl($contentModel->scheduleActionHref, $this->eventCartUrl($this->storyEventId($page, $section))) ?? '';
        }

        return $contentModel;
    }

    // This resolves the generated internal button URL for one page-definition and section-type pair.
    private function internalSectionButtonUrl(Page $page, PageSection $section): ?string
    {
        return match (trim($page->pageDefinitionCode)) {
            'fixed-home' => $this->homeSectionButtonUrl($section),
            'landing-jazz' => $this->landingJazzButtonUrl($section),
            'detail-jazz-event' => $this->detailJazzButtonUrl($page, $section),
            'detail-yummy-event' => $this->detailYummyButtonUrl($section),
            'landing-dance' => $this->landingDanceButtonUrl($section),
            'detail-dance-artist' => $this->detailDanceArtistButtonUrl($section),
            'landing-history' => $this->landingHistoryButtonUrl($section),
            'detail-history-event' => $this->detailHistoryButtonUrl($section),
            'landing-stories' => $this->landingStoriesButtonUrl($section),
            default => null,
        };
    }

    // This resolves the homepage CTA routes that always point at one public festival landing page.
    private function homeSectionButtonUrl(PageSection $section): ?string
    {
        return match (trim($section->sectionType)) {
            'jazz_card' => '/jazz',
            'yummy_card' => '/yummy',
            'dance_card' => '/dance',
            'stories_card' => '/stories',
            'history_card' => '/history',
            default => null,
        };
    }

    // This resolves the Jazz landing hero CTA anchor.
    private function landingJazzButtonUrl(PageSection $section): ?string
    {
        return trim($section->sectionType) === 'hero_banner' ? '#events' : null;
    }

    // This resolves the Jazz detail CTA links.
    private function detailJazzButtonUrl(Page $page, PageSection $section): ?string
    {
        return match (trim($section->sectionType)) {
            'event_hero' => '/jazz',
            'event_meta' => $this->eventCartUrl((int) $page->eventId),
            default => null,
        };
    }

    // This resolves the Yummy detail hero CTA anchor.
    private function detailYummyButtonUrl(PageSection $section): ?string
    {
        return trim($section->sectionType) === 'hero' ? '#sessions' : null;
    }

    // This resolves the Dance landing hero CTA anchor.
    private function landingDanceButtonUrl(PageSection $section): ?string
    {
        return trim($section->sectionType) === 'hero_banner' ? '#dance-events' : null;
    }

    // This resolves the Dance artist hero CTA anchor.
    private function detailDanceArtistButtonUrl(PageSection $section): ?string
    {
        return trim($section->sectionType) === 'artist_hero' ? '#event-schedule' : null;
    }

    // This resolves the History landing CTA anchors.
    private function landingHistoryButtonUrl(PageSection $section): ?string
    {
        return match (trim($section->sectionType)) {
            'history_hero_banner' => '#locations',
            'history_explore' => '#tickets',
            default => null,
        };
    }

    // This resolves the History detail hero CTA link back to the shared ticket section.
    private function detailHistoryButtonUrl(PageSection $section): ?string
    {
        return trim($section->sectionType) === 'history_detail_hero' ? '/history#tickets' : null;
    }

    // This resolves the Stories landing about CTA anchor.
    private function landingStoriesButtonUrl(PageSection $section): ?string
    {
        return trim($section->sectionType) === 'about_section' ? '/stories#story-highlights' : null;
    }

    // This prefers generated app routes while still allowing true external URLs from the CMS.
    private function preferredUrl(?string $storedUrl, ?string $generatedUrl): ?string
    {
        $normalizedStoredUrl = trim((string) $storedUrl);

        if ($normalizedStoredUrl !== '' && $this->isExternalUrl($normalizedStoredUrl)) {
            return $normalizedStoredUrl;
        }

        if ($generatedUrl !== null && $generatedUrl !== '') {
            return $generatedUrl;
        }

        return $normalizedStoredUrl !== '' ? $normalizedStoredUrl : null;
    }

    // This detects the CMS URLs that should stay editable because they leave the app.
    private function isExternalUrl(string $url): bool
    {
        return str_starts_with($url, 'http://')
            || str_starts_with($url, 'https://')
            || str_starts_with($url, '//')
            || str_starts_with($url, 'mailto:')
            || str_starts_with($url, 'tel:');
    }

    // This builds the shared internal cart route for one event-owned CTA.
    private function eventCartUrl(int $eventId): string
    {
        return $eventId > 0 ? '/cart?event=' . urlencode((string) $eventId) : '/cart';
    }

    // This resolves the Story event id from the current page context.
    private function storyEventId(Page $page, PageSection $section): int
    {
        return (int) ($section->event?->id ?? $page->eventId ?? 0);
    }
}
