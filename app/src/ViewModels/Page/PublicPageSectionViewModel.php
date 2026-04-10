<?php

namespace App\ViewModels\Page;

use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Models\Public\Page\StoryDetailGalleryContent;
use App\Models\Public\Page\StoryDetailHeroContent;
use App\Models\Public\Page\StoryDetailHighlightsContent;
use App\Models\Public\Page\StoryDetailInfoPanelsContent;
use App\Models\Public\Page\StoryDetailMediaScheduleContent;
use App\Models\Public\Page\StoryLandingAboutContent;
use App\Models\Public\Page\StoryLandingCardData;
use App\Models\Public\Page\StoryLandingCardsContent;
use App\Models\Public\Page\StoryLandingHeroContent;
use App\Models\Public\Page\StoryLandingInfoContent;
use App\Models\Database\Commerce\TicketPrice;
use App\ViewModels\Story\StoryCardViewModel;
use App\ViewModels\Story\StoryFilterViewModel;
use App\ViewModels\Story\StoryGalleryImageViewModel;
use App\ViewModels\Story\StoryHighlightCardViewModel;
use App\ViewModels\Story\StorySessionViewModel;

final class PublicPageSectionViewModel
{
    /**
     * @param StoryCardViewModel[] $storyCards
     * @param StoryFilterViewModel[] $storyFilters
     * @param StoryHighlightCardViewModel[] $storyHighlightCards
     * @param StorySessionViewModel[] $storySessions
     * @param StoryGalleryImageViewModel[] $storyGalleryImages
     */
    public function __construct(
        public readonly Page $page,
        public readonly PageSection $source,
        public readonly mixed $contentModel = null,
        public readonly array $storyCards = [],
        public readonly array $storyFilters = [],
        public readonly array $storyHighlightCards = [],
        public readonly array $storySessions = [],
        public readonly array $storyGalleryImages = [],
    ) {
        $this->id = $source->id;
        $this->pageId = $source->pageId;
        $this->sectionType = $source->sectionType;
        $this->title = $source->title;
        $this->content = $source->content;
        $this->imageUrl = $source->imageUrl;
        $this->sortOrder = $source->sortOrder;
        $this->buttonText = $source->buttonText;
        $this->buttonUrl = $source->buttonUrl;
        $this->labelText = $source->labelText;
        $this->subtitle = $source->subtitle;
        $this->data = $source->data;
        $this->event = $source->event;
        $this->events = $source->events;
        $this->detail_hero = $source->detail_hero;
        $this->videoUrl = $source->videoUrl;
        $this->sessions = $source->sessions;
        $this->image = $source->image;
        $this->images = $source->images;
        $this->prices = $source->prices;
        $this->pricesBySessionId = $source->pricesBySessionId;
        $this->displayAlbums = $source->displayAlbums;
        $this->emptyText = $source->emptyText;
        $this->titleText = $source->titleText;
        $this->filterLabels = $source->filterLabels;
        $this->displayCards = $source->displayCards;
        $this->backgroundImageUrl = $source->backgroundImageUrl;
        $this->labels = $source->labels;
        $this->displaySessions = $source->displaySessions;
        $this->resolvedTitle = $source->resolvedTitle;
        $this->resolvedContent = $source->resolvedContent;
        $this->playableVideoUrl = $source->playableVideoUrl;
        $this->videoMimeType = $source->videoMimeType;
        $this->hasPlayableVideo = $source->hasPlayableVideo;
        $this->eventId = $source->eventId;
        $this->returnTo = $source->returnTo;
        $this->restaurants = $source->restaurants;
        $this->filters = $source->filters;
        $this->artists = $source->artists;
        $this->albums = $source->albums;
        $this->min_price = $source->min_price;
        $this->passes = $source->passes;
        $this->hero = $source->hero;
        $this->dayCount = $source->dayCount;
        $this->eventTypeCount = $source->eventTypeCount;
        $this->venueCount = $source->venueCount;
        $this->locations = $source->locations;
    }

    public ?int $id;
    public int $pageId;
    public string $sectionType;
    public ?string $title;
    public ?string $content;
    public ?string $imageUrl;
    public ?int $sortOrder;
    public ?string $buttonText;
    public ?string $buttonUrl;
    public ?string $labelText;
    public ?string $subtitle;
    public mixed $data;
    public mixed $event;
    public mixed $events;
    public mixed $detail_hero;
    public mixed $videoUrl;
    public mixed $sessions;
    public mixed $image;
    public mixed $images;
    public mixed $prices;
    public mixed $pricesBySessionId;
    public mixed $displayAlbums;
    public ?string $emptyText;
    public ?string $titleText;
    public mixed $filterLabels;
    public mixed $displayCards;
    public ?string $backgroundImageUrl;
    public mixed $labels;
    public mixed $displaySessions;
    public ?string $resolvedTitle;
    public ?string $resolvedContent;
    public ?string $playableVideoUrl;
    public ?string $videoMimeType;
    public bool $hasPlayableVideo;
    public ?int $eventId;
    public ?string $returnTo;
    public mixed $restaurants;
    public mixed $filters;
    public mixed $artists;
    public mixed $albums;
    public mixed $min_price;
    public mixed $passes;
    public mixed $hero;
    public int $dayCount;
    public int $eventTypeCount;
    public int $venueCount;
    public mixed $locations;

    // This maps one public page section into the shared section viewmodel used by all public event pages. //
    public static function fromSection(Page $page, PageSection $section, string $viewFolder): self
    {
        $contentModel = self::resolveContentModel($viewFolder, $section);
        self::applyInternalLinks($page, $section, $contentModel);

        return new self(
            page: $page,
            source: $section,
            contentModel: $contentModel,
            storyCards: self::buildStoryCards($section->data, $contentModel),
            storyFilters: self::buildStoryFilters($section->data, $contentModel),
            storyHighlightCards: self::buildStoryHighlightCards($contentModel),
            storySessions: self::buildStorySessions($section, $contentModel),
            storyGalleryImages: self::buildStoryGalleryImages($contentModel, trim((string) ($section->event?->title ?? $page->title ?? ''))),
        );
    }

    // This maps the stored section content into the typed content model needed by the story section partials. //
    private static function resolveContentModel(string $viewFolder, PageSection $section): mixed
    {
        if ($viewFolder !== 'story') {
            return null;
        }

        $payload = self::decodePayload($section->content);

        return match ($section->sectionType) {
            'hero_banner' => StoryLandingHeroContent::fromPayload($payload),
            'about_section' => StoryLandingAboutContent::fromPayload($payload),
            'story_info' => StoryLandingInfoContent::fromPayload($payload),
            'story_cards' => StoryLandingCardsContent::fromPayload($payload),
            'hero' => StoryDetailHeroContent::fromPayload($payload),
            'story_info_panels' => StoryDetailInfoPanelsContent::fromPayload($payload),
            'story_highlights' => StoryDetailHighlightsContent::fromPayload($payload),
            'story_media_schedule' => StoryDetailMediaScheduleContent::fromPayload($payload),
            'gallery' => StoryDetailGalleryContent::fromPayload($payload),
            default => null,
        };
    }

    // Applies the internal button routes owned by the app instead of the CMS. //
    private static function applyInternalLinks(Page $page, PageSection $section, mixed $contentModel): void
    {
        self::applySectionButton($page, $section);
        self::applyStoryLinks($page, $section, $contentModel);
    }

    // Applies the generated internal button values for one public section. //
    private static function applySectionButton(Page $page, PageSection $section): void
    {
        $buttonUrl = self::internalSectionButtonUrl($page, $section);

        if ($buttonUrl === null) {
            return;
        }

        $section->buttonUrl = $buttonUrl;
        $section->buttonText = self::internalSectionButtonText($page, $section);
    }

    // Applies the generated internal Story links owned by the app. //
    private static function applyStoryLinks(Page $page, PageSection $section, mixed $contentModel): void
    {
        if ($contentModel instanceof StoryLandingInfoContent) {
            $contentModel->buttonHref = '/stories/schedule';
        }

        if ($contentModel instanceof StoryLandingCardsContent) {
            $contentModel->bottomCtaButtonHref = '/yummy';
        }

        if ($contentModel instanceof StoryDetailHeroContent) {
            $contentModel->backHref = '/stories';
            $contentModel->reserveHref = self::eventCartHref((int) ($section->event?->id ?? $page->eventId ?? 0));
        }

        if ($contentModel instanceof StoryDetailMediaScheduleContent) {
            $contentModel->scheduleActionHref = self::eventCartHref((int) ($section->event?->id ?? $page->eventId ?? 0));
        }
    }

    // Resolves the internal button URL owned by one public section. //
    private static function internalSectionButtonUrl(Page $page, PageSection $section): ?string
    {
        return match (trim($page->pageDefinitionCode)) {
            'fixed-home' => self::homeButtonUrl($section),
            'landing-jazz' => trim($section->sectionType) === 'hero_banner' ? '#events' : null,
            'detail-jazz-event' => self::jazzDetailButtonUrl($page, $section),
            'landing-dance' => trim($section->sectionType) === 'hero_banner' ? '#dance-events' : null,
            'detail-dance-artist' => trim($section->sectionType) === 'artist_hero' ? '#event-schedule' : null,
            'detail-yummy-event' => trim($section->sectionType) === 'hero' ? '#sessions' : null,
            'landing-history' => self::historyLandingButtonUrl($section),
            'detail-history-event' => trim($section->sectionType) === 'history_detail_hero' ? '/history#tickets' : null,
            'landing-stories' => trim($section->sectionType) === 'about_section' ? '/stories#story-highlights' : null,
            default => null,
        };
    }

    // Resolves the internal button text owned by one public section. //
    private static function internalSectionButtonText(Page $page, PageSection $section): ?string
    {
        return match (trim($page->pageDefinitionCode)) {
            'fixed-home' => self::homeButtonText($section),
            'landing-jazz' => self::jazzLandingButtonText($section),
            'detail-jazz-event' => self::jazzDetailButtonText($section),
            'landing-dance' => trim($section->sectionType) === 'hero_banner' ? 'View Program' : $section->buttonText,
            'detail-dance-artist' => trim($section->sectionType) === 'artist_hero' ? 'SEE EVENT SCHEDULE' : $section->buttonText,
            'detail-yummy-event' => trim($section->sectionType) === 'hero' ? 'View Sessions' : $section->buttonText,
            'landing-history' => self::historyLandingButtonText($section),
            'detail-history-event' => trim($section->sectionType) === 'history_detail_hero' ? 'Book a Tour' : $section->buttonText,
            'landing-stories' => trim($section->sectionType) === 'about_section' ? 'Explore Stories' : $section->buttonText,
            default => $section->buttonText,
        };
    }

    // Resolves the Jazz landing hero CTA label while preserving optional CMS overrides.
    private static function jazzLandingButtonText(PageSection $section): ?string
    {
        if (trim($section->sectionType) !== 'hero_banner') {
            return $section->buttonText;
        }

        $buttonText = trim((string) ($section->buttonText ?? ''));

        return $buttonText !== '' ? $section->buttonText : "See the festival's jazz events";
    }

    // Resolves the homepage landing route owned by one homepage card. //
    private static function homeButtonUrl(PageSection $section): ?string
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

    // Resolves the homepage CTA label owned by one homepage card. //
    private static function homeButtonText(PageSection $section): ?string
    {
        return match (trim($section->sectionType)) {
            'jazz_card' => 'Explore Jazz',
            'yummy_card' => 'Explore Yummy',
            'dance_card' => 'Explore Dance',
            'stories_card' => 'Explore Stories',
            'history_card' => 'Explore History',
            default => $section->buttonText,
        };
    }

    // Resolves the Jazz detail button URL owned by the app. //
    private static function jazzDetailButtonUrl(Page $page, PageSection $section): ?string
    {
        return match (trim($section->sectionType)) {
            'event_hero' => '/jazz',
            'event_meta' => self::eventCartHref((int) ($page->eventId ?? 0)),
            default => null,
        };
    }

    // Resolves the Jazz detail button text owned by the app. //
    private static function jazzDetailButtonText(PageSection $section): ?string
    {
        return match (trim($section->sectionType)) {
            'event_hero' => 'Back to main',
            'event_meta' => 'BUY TICKETS',
            default => $section->buttonText,
        };
    }

    // Resolves the History landing button URL owned by the app. //
    private static function historyLandingButtonUrl(PageSection $section): ?string
    {
        return match (trim($section->sectionType)) {
            'history_hero_banner' => '#locations',
            'history_explore' => '#tickets',
            default => null,
        };
    }

    // Resolves the History landing button text owned by the app. //
    private static function historyLandingButtonText(PageSection $section): ?string
    {
        return match (trim($section->sectionType)) {
            'history_hero_banner' => 'Explore Historic Venues',
            'history_explore' => 'Book your Tickets',
            default => $section->buttonText,
        };
    }

    // This maps the typed Story landing cards into the section-level story card viewmodels. //
    private static function buildStoryCards(mixed $data, mixed $contentModel): array
    {
        if (!is_array($data) || !$contentModel instanceof StoryLandingCardsContent) {
            return [];
        }

        return array_map(
            static fn(StoryLandingCardData $card): StoryCardViewModel => new StoryCardViewModel(
                eventId: $card->eventId,
                title: $card->title,
                href: $card->href,
                meta: $card->meta,
                time: $card->time,
                location: $card->location,
                price: $card->price,
                image: $card->image,
                imageAlt: $card->imageAlt,
                actionLabel: $contentModel->cardActionLabel,
                dayFilters: $card->dayFilters,
                languageFilters: $card->languageFilters,
                ageFilter: $card->ageFilter,
            ),
            array_values(array_filter($data, static fn($card): bool => $card instanceof StoryLandingCardData))
        );
    }

    // This maps the typed Story landing cards into the section-level story filter viewmodels. //
    private static function buildStoryFilters(mixed $data, mixed $contentModel): array
    {
        $cards = self::buildStoryCards($data, $contentModel);

        if ($cards === [] || !$contentModel instanceof StoryLandingCardsContent) {
            return [];
        }

        $filters = [];
        self::appendStoryFilter($filters, 'all', $contentModel->allFilterLabel);

        foreach ($cards as $card) {
            foreach ($card->languageFilters as $language) {
                self::appendStoryFilter($filters, strtolower($language), $language);
            }
        }

        foreach ($cards as $card) {
            foreach ($card->dayFilters as $day) {
                self::appendStoryFilter($filters, strtolower($day), $day);
            }
        }

        $ages = [];

        foreach ($cards as $card) {
            if ($card->ageFilter !== '') {
                $ages[$card->ageFilter] = $card->ageFilter;
            }
        }

        $orderedAges = array_values($ages);
        usort($orderedAges, static fn(string $left, string $right): int => (int) filter_var($left, FILTER_SANITIZE_NUMBER_INT) <=> (int) filter_var($right, FILTER_SANITIZE_NUMBER_INT));

        foreach ($orderedAges as $age) {
            self::appendStoryFilter($filters, strtolower($age), $age);
        }

        return $filters;
    }

    // This maps the Story highlights payload into the section-level highlight card viewmodels. //
    private static function buildStoryHighlightCards(mixed $contentModel): array
    {
        if (!$contentModel instanceof StoryDetailHighlightsContent) {
            return [];
        }

        $source = [
            [$contentModel->highlight1Title, $contentModel->highlight1Body, $contentModel->highlight1Image],
            [$contentModel->highlight2Title, $contentModel->highlight2Body, $contentModel->highlight2Image],
            [$contentModel->highlight3Title, $contentModel->highlight3Body, $contentModel->highlight3Image],
        ];
        $cards = [];

        foreach ($source as [$title, $body, $image]) {
            if ($title === '' && $body === '' && $image === '') {
                continue;
            }

            $cards[] = new StoryHighlightCardViewModel(
                image: self::publicPathValue($image),
                title: $title,
                body: $body,
            );
        }

        return $cards;
    }

    // This maps the live Story sessions into the section-level Story session viewmodels. //
    private static function buildStorySessions(PageSection $section, mixed $contentModel): array
    {
        if (!$contentModel instanceof StoryDetailMediaScheduleContent || !is_array($section->sessions) || !is_array($section->prices)) {
            return [];
        }

        $pricesBySessionId = is_array($section->pricesBySessionId ?? null)
            ? $section->pricesBySessionId
            : self::groupPricesBySessionId($section->prices);
        $eventTitle = trim((string) ($section->event?->title ?? ''));
        $reserveHref = trim((string) ($contentModel->scheduleActionHref !== '' ? $contentModel->scheduleActionHref : self::eventCartHref((int) ($section->event?->id ?? 0))));

        return array_map(
            static function ($session) use ($pricesBySessionId, $eventTitle, $reserveHref): StorySessionViewModel {
                $sessionId = (int) ($session->id ?? 0);

                return new StorySessionViewModel(
                    day: self::formatSessionDay($session),
                    time: self::formatSessionTime($session),
                    language: trim((string) ($session->language ?? '')),
                    location: self::firstNonEmpty([
                        $session->locationName ?? '',
                        trim((string) (($session->locationAddress ?? '') . ' ' . ($session->locationCity ?? ''))),
                    ]),
                    price: self::formatPriceRange($pricesBySessionId[$sessionId] ?? []),
                    remarks: self::firstNonEmpty([
                        trim((string) ($session->remarks ?? '')),
                        $eventTitle,
                    ]),
                    reserveHref: ((int) ($session->availableSeats ?? 0)) > 0 ? $reserveHref : '',
                );
            },
            $section->sessions
        );
    }

    /**
     * @param array<int, \App\Models\Database\Commerce\TicketPrice> $prices
     * @return array<int, array<int, \App\Models\Database\Commerce\TicketPrice>>
     */
    private static function groupPricesBySessionId(array $prices): array
    {
        $grouped = [];

        foreach ($prices as $price) {
            $grouped[$price->sessionId][] = $price;
        }

        return $grouped;
    }

    // This maps the Story gallery payload into the section-level gallery image viewmodels. //
    private static function buildStoryGalleryImages(mixed $contentModel, string $fallbackAlt): array
    {
        if (!$contentModel instanceof StoryDetailGalleryContent) {
            return [];
        }

        $source = [
            [$contentModel->galleryImage1, $contentModel->galleryImage1Alt],
            [$contentModel->galleryImage2, $contentModel->galleryImage2Alt],
            [$contentModel->galleryImage3, $contentModel->galleryImage3Alt],
        ];
        $images = [];

        foreach ($source as [$image, $altText]) {
            $path = self::publicPathValue($image);

            if ($path === '') {
                continue;
            }

            $images[] = new StoryGalleryImageViewModel(
                image: $path,
                altText: self::firstNonEmpty([$altText, $fallbackAlt]),
            );
        }

        return $images;
    }

    // This appends one Story landing filter only once while preserving the public filter order. //
    private static function appendStoryFilter(array &$filters, string $key, string $label): void
    {
        $normalizedKey = trim($key);
        $normalizedLabel = trim($label);

        if ($normalizedKey === '' || $normalizedLabel === '') {
            return;
        }

        foreach ($filters as $filter) {
            if ($filter->key === $normalizedKey) {
                return;
            }
        }

        $filters[] = new StoryFilterViewModel(
            key: $normalizedKey,
            label: $normalizedLabel,
        );
    }

    // This formats the shared Story ticket prices into the public section label. //
    private static function formatPriceRange(array $prices): string
    {
        if ($prices === []) {
            return '';
        }

        $values = array_map(static fn(TicketPrice $price): float => $price->finalPrice(), $prices);
        $min = min($values);
        $max = max($values);

        if ($max <= 0.0) {
            return 'Pay as you like';
        }

        if ($min === $max) {
            return 'EUR ' . number_format($min, 2);
        }

        return 'EUR ' . number_format($min, 2) . ' - EUR ' . number_format($max, 2);
    }

    // This formats one Story session date into the public section day label. //
    private static function formatSessionDay(mixed $session): string
    {
        $timestamp = strtotime((string) ($session->sessionDate ?? ''));

        return $timestamp !== false ? date('D d M', $timestamp) : (string) ($session->sessionDate ?? '');
    }

    // This formats one Story session time range into the public section time label. //
    private static function formatSessionTime(mixed $session): string
    {
        return substr((string) ($session->startTime ?? ''), 0, 5) . ' - ' . substr((string) ($session->endTime ?? ''), 0, 5);
    }

    // This builds the shared cart URL for one public Story event action. //
    private static function eventCartHref(int $eventId): string
    {
        return $eventId > 0
            ? '/cart?event=' . urlencode((string) $eventId)
            : '/cart';
    }

    // This decodes one section payload into an array for the typed content models. //
    private static function decodePayload(?string $value): array
    {
        $trimmed = trim((string) $value);

        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : [];
    }

    // This returns one public image path when the stored value already points at a public asset. //
    private static function publicPathValue(mixed $value): string
    {
        $path = trim((string) $value);

        if ($path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return '';
    }

    // This returns the first non-empty value from one ordered list of section strings. //
    private static function firstNonEmpty(array $values): string
    {
        foreach ($values as $value) {
            $trimmed = trim((string) $value);

            if ($trimmed !== '') {
                return $trimmed;
            }
        }

        return '';
    }
}