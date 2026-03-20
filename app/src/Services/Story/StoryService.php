<?php

namespace App\Services\Story;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\SessionWithLocation;
use App\Models\Story\StoryDetailPageData;
use App\Models\Story\StoryLandingCardData;
use App\Models\Story\StoryLandingPageData;
use App\Models\Story\StoryScheduleDayGroup;
use App\Models\Story\StoryScheduleEntry;
use App\Models\Story\StorySchedulePageData;
use App\Models\TicketPrice;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Ticket\TicketService;
use RuntimeException;
use Throwable;

class StoryService implements IStoryService
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?ISessionRepository $sessionRepository = null,
        private ?ILocationRepository $locationRepository = null,
        private ?EventService $eventService = null,
        private ?TicketService $ticketService = null,
        private ?ImageService $imageService = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $pageSectionRepository ?? new PageSectionRepository();
        $this->sessionRepository = $sessionRepository ?? new SessionRepository();
        $this->locationRepository = $locationRepository ?? new LocationRepository();
        $this->eventService = $eventService ?? new EventService();
        $this->ticketService = $ticketService ?? new TicketService();
        $this->imageService = $imageService ?? new ImageService();
    }

    public function getLandingPage(): ?Page
    {
        try {
            return $this->pageRepository->findBySlug('stories');
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story landing page.', 0, $exception);
        }
    }

    public function getLandingPageWithSections(): ?Page
    {
        $page = $this->getLandingPage();

        if ($page !== null && $page->id !== null) {
            $page->sections = $this->getSectionsForPage($page->id);
        }

        return $page;
    }

    public function getLandingPageData(): StoryLandingPageData
    {
        $page = $this->getLandingPageWithSections();

        if ($page === null || $page->id === null) {
            throw new RuntimeException('Story landing page not found.');
        }

        return new StoryLandingPageData(
            page: $page,
            cards: $this->getLandingCards(),
        );
    }

    public function getDetailPageDataBySlug(string $slug): StoryDetailPageData
    {
        $event = $this->getEventBySlug($slug);

        if ($event === null || $event->id === null) {
            throw new RuntimeException('Story event not found.');
        }

        $page = $this->getPageByEventId($event->id);

        if ($page === null || $page->id === null) {
            throw new RuntimeException('Story detail page not found.');
        }

        return new StoryDetailPageData(
            event: $event,
            page: $page,
            sessions: $this->getSessionsForEvent($event->id),
            prices: $this->getPricesForEvent($event->id),
            images: $this->getImagesForEvent($event->id),
        );
    }

    public function getSchedulePageData(): StorySchedulePageData
    {
        $page = $this->getLandingPageWithSections();

        if ($page === null || $page->id === null) {
            throw new RuntimeException('Story schedule page not found.');
        }

        return new StorySchedulePageData(
            page: $page,
            groups: $this->getScheduleGroups(),
        );
    }

    public function getSectionsForPage(int $pageId): array
    {
        try {
            return $this->pageSectionRepository->findByPageId($pageId);
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story page sections.', 0, $exception);
        }
    }

    public function getStoryEvents(): array
    {
        try {
            return $this->eventService->findByType('Stories');
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story events.', 0, $exception);
        }
    }

    public function getEventBySlug(string $slug): ?Event
    {
        try {
            return $this->eventService->findBySlug(trim($slug));
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story event.', 0, $exception);
        }
    }

    public function getPageByEventId(int $eventId): ?Page
    {
        try {
            $page = $this->pageRepository->findByEventId($eventId);

            if ($page !== null && $page->id !== null) {
                $page->sections = $this->getSectionsForPage($page->id);
            }

            return $page;
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story detail page.', 0, $exception);
        }
    }

    public function getPageBySlug(string $slug): ?Page
    {
        try {
            $page = $this->pageRepository->findBySlug(trim($slug));

            if ($page !== null && $page->id !== null) {
                $page->sections = $this->getSectionsForPage($page->id);
            }

            return $page;
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story page.', 0, $exception);
        }
    }

    public function getSessionsForEvent(int $eventId): array
    {
        try {
            $sessions = $this->sessionRepository->findByEventId($eventId);
            $locationIds = array_values(array_unique(array_map(
                static fn(Session $session): int => $session->locationId,
                $sessions
            )));
            $locations = $this->locationRepository->findByIds($locationIds);

            return array_map(
                static function (Session $session) use ($locations): SessionWithLocation {
                    $location = $locations[$session->locationId] ?? null;

                    return new SessionWithLocation(
                        id: $session->id,
                        eventId: $session->eventId,
                        sessionDate: $session->sessionDate,
                        startTime: $session->startTime,
                        endTime: $session->endTime,
                        language: $session->language,
                        totalSeats: $session->totalSeats,
                        availableSeats: $session->availableSeats,
                        remarks: $session->remarks,
                        locationName: $location?->name ?? '',
                        locationAddress: $location?->address ?? '',
                        locationCity: $location?->city ?? '',
                    );
                },
                $sessions
            );
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story sessions.', 0, $exception);
        }
    }

    public function getPricesForEvent(int $eventId): array
    {
        try {
            return $this->ticketService->findPricingByEventId($eventId);
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story prices.', 0, $exception);
        }
    }

    public function getImagesForEvent(int $eventId): array
    {
        try {
            return $this->imageService->findByEventAndTypes($eventId, [
                'card_image',
                'detail_hero',
                'gallery_1',
                'gallery_2',
                'gallery_3',
            ]);
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story images.', 0, $exception);
        }
    }

    public function getLandingCards(): array
    {
        $page = $this->getLandingPageWithSections();
        $cardsSection = $page !== null ? $this->findFirstSection($page->sections, 'story_cards') : null;
        $cardsPayload = $this->decodePayload($cardsSection?->content);
        $legacyCards = is_array($cardsPayload['cards'] ?? null) ? $cardsPayload['cards'] : [];
        $cards = [];

        foreach ($this->getStoryEvents() as $index => $event) {
            if ($event->id === null) {
                continue;
            }

            $eventPage = $this->getPageByEventId($event->id);
            if ($eventPage === null) {
                continue;
            }

            $legacyCard = $this->resolveLegacyCardOverride($legacyCards, $index, $eventPage, $event);
            $sessions = $this->getSessionsForEvent($event->id);
            $prices = $this->getPricesForEvent($event->id);
            $images = $this->getImagesForEvent($event->id);
            $firstSession = $sessions[0] ?? null;

            $cards[] = new StoryLandingCardData(
                eventId: $event->id,
                title: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['title'] ?? null),
                    $this->stringValue($aboutSection?->title),
                    $event->title,
                ]),
                href: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['href'] ?? null),
                    $eventPage->slug !== null ? '/stories/' . $eventPage->slug : '',
                ]),
                meta: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['meta'] ?? null),
                    $this->stringValue($event->description),
                ]),
                time: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['time'] ?? null),
                    $this->formatSessionTime($firstSession),
                ]),
                location: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['location'] ?? null),
                    $firstSession?->locationName ?? '',
                ]),
                price: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['price'] ?? null),
                    $this->formatPriceRange($prices),
                ]),
                image: $this->normalizeImagePath($this->firstNonEmpty([
                    $this->stringValue($legacyCard['image'] ?? null),
                    $event->hero_image,
                    $this->findImageByType($images, 'card_image')?->fileName,
                    $this->findImageByType($images, 'detail_hero')?->fileName,
                ])),
                imageAlt: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['imageAlt'] ?? null),
                    $this->findImageByType($images, 'card_image')?->altText ?? '',
                    $event->title,
                ]),
                actionLabel: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['actionLabel'] ?? null),
                    'Read more',
                ]),
            );
        }

        return $cards;
    }

    public function getScheduleGroups(): array
    {
        $groupEntries = [];
        $groupOrder = [];

        foreach ($this->getStoryEvents() as $event) {
            if ($event->id === null) {
                continue;
            }

            $page = $this->getPageByEventId($event->id);
            if ($page === null || $page->slug === null || $page->slug === '') {
                continue;
            }

            $sessions = $this->getSessionsForEvent($event->id);

            if ($sessions === []) {
                continue;
            }

            $prices = $this->getPricesForEvent($event->id);
            $images = $this->getImagesForEvent($event->id);
            $imagePath = $this->resolveScheduleImagePath($images, $event->hero_image);
            $imageAlt = $this->firstNonEmpty([
                $this->findImageByType($images, 'card_image')?->altText ?? '',
                $event->title,
            ]);
            $eventSummary = $this->resolveSummary($event);
            $ageLabel = $this->resolveAgeLabel($sessions);
            $priceLabel = $this->resolvePriceLabel($prices);
            $detailHref = '/stories/' . $page->slug;

            foreach ($sessions as $session) {
                $dayKey = $this->formatDayKey($session);
                $dayLabel = $this->formatDayLabel($session);

                $groupOrder[$dayKey] = $groupOrder[$dayKey] ?? $session->sessionDate;
                $groupEntries[$dayKey]['label'] = $dayLabel;
                $groupEntries[$dayKey]['entries'][] = new StoryScheduleEntry(
                    dayKey: $dayKey,
                    dayLabel: $dayLabel,
                    dayShortLabel: $this->formatDayShortLabel($session),
                    eventTitle: $event->title,
                    eventSummary: $eventSummary,
                    timeLabel: $this->formatSessionTime($session),
                    venueName: $session->locationName,
                    venueAddress: $this->formatVenueAddress($session),
                    ageLabel: $ageLabel,
                    languageLabel: $this->resolveLanguageLabel($session),
                    priceLabel: $priceLabel,
                    detailHref: $detailHref,
                    detailLabel: 'View details',
                    imagePath: $imagePath,
                    imageAlt: $imageAlt,
                );
            }
        }

        $groups = [];

        foreach ($groupEntries as $dayKey => $group) {
            $entries = $group['entries'] ?? [];
            usort($entries, function (StoryScheduleEntry $left, StoryScheduleEntry $right): int {
                $comparison = strcmp($left->timeLabel, $right->timeLabel);
                if ($comparison !== 0) {
                    return $comparison;
                }

                return strcmp($left->eventTitle, $right->eventTitle);
            });

            $groups[] = new StoryScheduleDayGroup(
                dayKey: (string) $dayKey,
                dayLabel: $this->stringValue($group['label'] ?? null),
                anchorId: 'story-schedule-' . (string) $dayKey,
                entries: $entries,
            );
        }

        usort($groups, function (StoryScheduleDayGroup $left, StoryScheduleDayGroup $right) use ($groupOrder): int {
            return strcmp($groupOrder[$left->dayKey] ?? '', $groupOrder[$right->dayKey] ?? '');
        });

        return $groups;
    }

    private function findFirstSection(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $sectionType && ($section->isVisible ?? true)) {
                return $section;
            }
        }

        return null;
    }

    /** @return array<string, mixed> */
    private function decodePayload(?string $value): array
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function resolveScheduleImagePath(array $images, ?string $eventImage): string
    {
        if ($this->stringValue($eventImage) !== '') {
            return $this->normalizeImagePath($eventImage);
        }

        foreach (['card_image', 'detail_hero', 'gallery_1'] as $imageType) {
            foreach ($images as $image) {
                if ($image->imageType === $imageType && $image->fileName !== '') {
                    return $this->normalizeImagePath($image->fileName);
                }
            }
        }

        return $this->normalizeImagePath($this->firstNonEmpty([$eventImage]));
    }

    private function resolveSummary(Event $event): string
    {
        return $this->stringValue($event->description);
    }

    private function resolveAgeLabel(array $sessions): string
    {
        foreach ($sessions as $session) {
            if ($session->remarks !== null && preg_match('/(\d+\+|\d+-\d+)/', $session->remarks, $matches) === 1) {
                return $matches[1];
            }
        }

        return '';
    }

    private function resolvePriceLabel(array $prices): string
    {
        if ($prices !== []) {
            return $this->formatPriceRange($prices);
        }

        return '';
    }

    private function resolveLanguageLabel(SessionWithLocation $session): string
    {
        return strtoupper($this->stringValue($session->language));
    }

    private function formatDayKey(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);
        return $timestamp !== false ? strtolower(date('l', $timestamp)) : strtolower($session->sessionDate);
    }

    private function formatDayLabel(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);
        return $timestamp !== false ? date('l', $timestamp) : $session->sessionDate;
    }

    private function formatDayShortLabel(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);
        return $timestamp !== false ? strtoupper(date('D', $timestamp)) : strtoupper(substr($session->sessionDate, 0, 3));
    }

    private function formatVenueAddress(SessionWithLocation $session): string
    {
        return $this->firstNonEmpty([
            trim($session->locationAddress . ', ' . $session->locationCity, ', '),
            $session->locationAddress,
            $session->locationCity,
        ]);
    }

    private function resolveLegacyCardOverride(array $legacyCards, int $index, Page $page, Event $event): array
    {
        $pageHref = $page->slug !== null ? '/stories/' . $page->slug : '';

        foreach ($legacyCards as $legacyCard) {
            if (!is_array($legacyCard)) {
                continue;
            }

            $href = $this->stringValue($legacyCard['href'] ?? null);
            $title = $this->stringValue($legacyCard['title'] ?? null);

            if ($href !== '' && $href === $pageHref) {
                return $legacyCard;
            }

            if ($title !== '' && strcasecmp($title, $event->title) === 0) {
                return $legacyCard;
            }
        }

        return is_array($legacyCards[$index] ?? null) ? $legacyCards[$index] : [];
    }

    private function findImageByType(array $images, string $imageType): ?Image
    {
        foreach ($images as $image) {
            if ($image->imageType === $imageType) {
                return $image;
            }
        }

        return null;
    }

    private function formatPriceRange(array $prices): string
    {
        if ($prices === []) {
            return '';
        }

        $values = array_map(static fn(TicketPrice $price): float => $price->finalPrice(), $prices);
        $min = min($values);
        $max = max($values);

        if ($min === $max) {
            return 'EUR ' . number_format($min, 2);
        }

        return 'EUR ' . number_format($min, 2) . ' - EUR ' . number_format($max, 2);
    }

    private function formatSessionTime(?SessionWithLocation $session): string
    {
        if ($session === null) {
            return '';
        }

        return substr($session->startTime, 0, 5) . ' - ' . substr($session->endTime, 0, 5);
    }

    private function normalizeImagePath(mixed $value): string
    {
        $path = trim((string) $value);
        if ($path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return '/assets/media/' . ltrim($path, '/');
    }

    private function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    private function firstNonEmpty(array $values): string
    {
        foreach ($values as $value) {
            $text = trim((string) $value);
            if ($text !== '') {
                return $text;
            }
        }

        return '';
    }
}
