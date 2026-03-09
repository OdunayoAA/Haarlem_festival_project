<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Image;
use App\Models\Location;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Repositories\IStoryRepository;
use App\Repositories\StoryRepository;
use App\ViewModels\Admin\StoryAdminCardViewModel;
use App\ViewModels\Admin\StoryAdminDetailViewModel;
use App\ViewModels\Admin\StoryAdminHomepageViewModel;
use App\ViewModels\Story\StoryDetailPageViewModel;
use App\ViewModels\Story\StoryDetailSessionViewModel;
use App\ViewModels\Story\StoryLandingPageViewModel;
use App\ViewModels\Story\StoryLandingStepViewModel;

final class StoryService implements IStoryService
{
    // Create default StoryService with concrete repository.
    public static function createDefault(): self
    {
        return new self(new StoryRepository());
    }

    // Inject Story repository dependency.
    public function __construct(
        private IStoryRepository $storyRepository,
    ) {}

    // Build typed public Story landing page view model.
    public function getLandingPage(): StoryLandingPageViewModel
    {
        try {
            $page = $this->storyRepository->findLandingPage();
            $sections = $page?->id !== null
                ? $this->storyRepository->findLandingSections((int)$page->id)
                : [];
            $events = $this->storyRepository->findLandingEvents();

            $hero = $this->firstSection($sections, 'hero_banner');
            $about = $this->firstSection($sections, 'about_section');
            $cardsIntro = $this->firstSection($sections, 'story_cards');
            $heroPayload = $this->decodePayload($hero?->content);
            $aboutPayload = $this->decodePayload($about?->content);
            $cardsPayload = $this->decodePayload($cardsIntro?->content);

            $aboutParagraphOne = (string)($aboutPayload['paragraphOne'] ?? '');
            $aboutParagraphTwo = (string)($aboutPayload['paragraphTwo'] ?? '');
            $aboutBody = $this->joinParagraphs($aboutParagraphOne, $aboutParagraphTwo);
            if ($aboutBody === '') {
                $aboutBody = (string)($about?->content ?? '');
                [$aboutParagraphOne, $aboutParagraphTwo] = $this->splitIntoTwoParagraphs($aboutBody);
            }

            $steps = [];
            foreach ($sections as $section) {
                if ($section->section_type !== 'how_it_works') {
                    continue;
                }

                $steps[] = new StoryLandingStepViewModel(
                    title: (string)($section->title ?? ''),
                    content: (string)($section->content ?? ''),
                    imageUrl: $this->normalizeImagePath($section->image_url),
                );
            }

            return new StoryLandingPageViewModel(
                page: $page,
                heroEyebrow: (string)($heroPayload['eyebrow'] ?? ''),
                heroTitle: (string)($hero?->title ?? ''),
                heroSubline: (string)($heroPayload['subline'] ?? ''),
                heroSubtitle: (string)($heroPayload['subtitle'] ?? $hero?->content ?? ''),
                heroImage: $this->normalizeImagePath($hero?->image_url),
                aboutChipLabel: (string)($aboutPayload['chipLabel'] ?? ''),
                aboutTitle: (string)($about?->title ?? ''),
                aboutBody: $aboutBody,
                aboutParagraphOne: $aboutParagraphOne,
                aboutParagraphTwo: $aboutParagraphTwo,
                aboutImage: $this->normalizeImagePath($about?->image_url),
                aboutMainImageCaption: (string)($aboutPayload['mainImageCaption'] ?? ''),
                aboutButtonLabel: (string)($aboutPayload['buttonLabel'] ?? ''),
                aboutButtonHref: (string)($aboutPayload['buttonHref'] ?? ''),
                aboutSecondaryButtonLabel: (string)($aboutPayload['secondaryButtonLabel'] ?? ''),
                aboutSecondaryButtonHref: (string)($aboutPayload['secondaryButtonHref'] ?? ''),
                aboutGalleryImage1: $this->normalizeImagePath((string)($aboutPayload['galleryImage1'] ?? '')),
                aboutGalleryImage2: $this->normalizeImagePath((string)($aboutPayload['galleryImage2'] ?? '')),
                aboutGalleryImage3: $this->normalizeImagePath((string)($aboutPayload['galleryImage3'] ?? '')),
                aboutGalleryImage4: $this->normalizeImagePath((string)($aboutPayload['galleryImage4'] ?? '')),
                aboutExpectTitle: (string)($aboutPayload['expectTitle'] ?? ''),
                aboutExpectBody: (string)($aboutPayload['expectBody'] ?? ''),
                aboutBudgetTitle: (string)($aboutPayload['budgetTitle'] ?? ''),
                aboutBudgetBody: (string)($aboutPayload['budgetBody'] ?? ''),
                cardsIntroTitle: (string)($cardsIntro?->title ?? ''),
                cardsIntroBody: (string)($cardsPayload['introBody'] ?? $cardsIntro?->content ?? ''),
                highlightsFiltersLabel: (string)($cardsPayload['filtersLabel'] ?? ''),
                highlightsFiltersCsv: (string)($cardsPayload['filtersCsv'] ?? ''),
                promoTitle: (string)($cardsPayload['promoTitle'] ?? ''),
                promoButtonLabel: (string)($cardsPayload['promoButtonLabel'] ?? ''),
                promoButtonHref: (string)($cardsPayload['promoButtonHref'] ?? ''),
                promoBody: (string)($cardsPayload['promoBody'] ?? ''),
                events: $this->normalizeEvents($events),
                howItWorksSteps: $steps,
            );
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to load Story landing page');
        }
    }

    // Build typed public Story detail page view model by event slug.
    public function getDetailPageBySlug(string $slug): ?StoryDetailPageViewModel
    {
        $slug = trim($slug);
        if ($slug === '') {
            return null;
        }

        try {
            $event = $this->storyRepository->findEventBySlug($slug);
            if ($event === null || $event->id === null) {
                return null;
            }

            $page = $this->storyRepository->findDetailPageByEventId((int)$event->id);
            $sections = $page?->id !== null
                ? $this->storyRepository->findDetailSections((int)$page->id)
                : [];

            $sessions = $this->storyRepository->findSessionsByEventId((int)$event->id);
            $locations = $this->storyRepository->findLocationsByEventId((int)$event->id);
            $ticketPrices = $this->storyRepository->findTicketPricesByEventId((int)$event->id);
            $images = $this->normalizeImages($this->storyRepository->findImagesByEventId((int)$event->id));

            $about = $this->firstSection($sections, 'about_us');
            $sessionsIntro = $this->firstSection($sections, 'sessions_timing');
            $pricing = $this->firstSection($sections, 'pricing');
            $gallery = $this->firstSection($sections, 'gallery');

            $sessionRows = [];
            foreach ($sessions as $session) {
                $sessionRows[] = new StoryDetailSessionViewModel(
                    day: $this->formatDay($session->session_date),
                    time: $this->formatTimeRange($session->start_time, $session->end_time),
                    language: (string)($session->language ?? ''),
                    location: $this->locationName((int)$session->location_id, $locations),
                    price: $this->sessionPriceLabel((int)$session->id, $ticketPrices),
                    remarks: (string)($session->remarks ?? ''),
                );
            }

            $event = new Event(
                id: $event->id,
                event_type_id: $event->event_type_id,
                title: $event->title,
                slug: $event->slug,
                description: $event->description,
                hero_image: $this->normalizeImagePath($event->hero_image),
                created_by: $event->created_by,
                created_at: $event->created_at,
            );

            return new StoryDetailPageViewModel(
                page: $page,
                event: $event,
                introTitle: (string)($about?->title ?? ''),
                introBody: (string)($about?->content ?? ''),
                sessionsTitle: (string)($sessionsIntro?->title ?? ''),
                sessionsBody: (string)($sessionsIntro?->content ?? ''),
                pricingTitle: (string)($pricing?->title ?? ''),
                pricingBody: (string)($pricing?->content ?? ''),
                galleryTitle: (string)($gallery?->title ?? ''),
                sessions: $sessionRows,
                images: $images,
            );
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to load Story detail page');
        }
    }

    // Build typed Story admin homepage editor view model.
    public function getAdminHomepage(): StoryAdminHomepageViewModel
    {
        try {
            $landing = $this->getLandingPage();
            $firstEvent = $landing->events[0] ?? null;

            return new StoryAdminHomepageViewModel(
                title: 'Story CMS',
                css: '/css/story/story_edit.css',
                csrf: \App\Framework\Csrf::token(),
                firstEventId: (int)($firstEvent?->id ?? 0),
                heroEyebrow: $landing->heroEyebrow,
                heroTitle: $landing->heroTitle,
                heroSubline: $landing->heroSubline,
                heroBackgroundImage: (string)($landing->heroImage ?? ''),
                heroSubtitle: $landing->heroSubtitle,
                aboutChipLabel: $landing->aboutChipLabel,
                aboutTitle: $landing->aboutTitle,
                aboutMainImage: (string)($landing->aboutImage ?? ''),
                aboutParagraphOne: $landing->aboutParagraphOne,
                aboutParagraphTwo: $landing->aboutParagraphTwo,
                aboutMainImageCaption: $landing->aboutMainImageCaption,
                aboutButtonLabel: $landing->aboutButtonLabel,
                aboutButtonHref: $landing->aboutButtonHref,
                aboutSecondaryButtonLabel: $landing->aboutSecondaryButtonLabel,
                aboutSecondaryButtonHref: $landing->aboutSecondaryButtonHref,
                aboutGalleryImage1: (string)($landing->aboutGalleryImage1 ?? ''),
                aboutGalleryImage2: (string)($landing->aboutGalleryImage2 ?? ''),
                aboutGalleryImage3: (string)($landing->aboutGalleryImage3 ?? ''),
                aboutGalleryImage4: (string)($landing->aboutGalleryImage4 ?? ''),
                aboutExpectTitle: $landing->aboutExpectTitle,
                aboutExpectBody: $landing->aboutExpectBody,
                aboutBudgetTitle: $landing->aboutBudgetTitle,
                aboutBudgetBody: $landing->aboutBudgetBody,
                highlightsTitle: $landing->cardsIntroTitle,
                highlightsFiltersLabel: $landing->highlightsFiltersLabel,
                highlightsFiltersCsv: $landing->highlightsFiltersCsv,
                promoTitle: $landing->promoTitle,
                promoButtonLabel: $landing->promoButtonLabel,
                promoButtonHref: $landing->promoButtonHref,
                promoBody: $landing->promoBody,
                storyCards: $this->buildAdminCardsFromEvents($landing->events),
            );
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to load Story admin homepage');
        }
    }

    // Build typed Story admin detail editor view model for one event.
    public function getAdminDetail(int $eventId): ?StoryAdminDetailViewModel
    {
        if ($eventId <= 0) {
            return null;
        }

        try {
            $event = $this->storyRepository->findEventById($eventId);
            if ($event === null || $event->slug === '') {
                return null;
            }

            $detail = $this->getDetailPageBySlug($event->slug);
            if ($detail === null) {
                return null;
            }

            [$paragraphOne, $paragraphTwo, $paragraphThree] = $this->splitIntoThreeParagraphs($detail->introBody);

            return new StoryAdminDetailViewModel(
                title: 'Story CMS',
                css: '/css/story/story_edit.css',
                csrf: \App\Framework\Csrf::token(),
                eventId: $eventId,
                detailTitle: $detail->event->title,
                detailParagraphOne: $paragraphOne,
                detailParagraphTwo: $paragraphTwo,
                detailParagraphThree: $paragraphThree,
                detailImageUrl: (string)($detail->event->hero_image ?? ''),
                detailInfoLeftTitle: $detail->pricingTitle,
                detailInfoLeftBody: $detail->pricingBody,
                detailInfoLeftNote: '',
                detailInfoRightTitle: $detail->sessionsTitle,
                detailInfoRightBody: $detail->sessionsBody,
                detailGalleryTitle: $detail->galleryTitle,
            );
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to load Story admin detail');
        }
    }

    // Find the first section by section type from a section list.
    private function firstSection(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->section_type === $sectionType) {
                return $section;
            }
        }

        return null;
    }

    // Normalize event image paths for public/admin output.
    private function normalizeEvents(array $events): array
    {
        return array_map(
            fn(Event $event): Event => new Event(
                id: $event->id,
                event_type_id: $event->event_type_id,
                title: $event->title,
                slug: $event->slug,
                description: $event->description,
                hero_image: $this->normalizeImagePath($event->hero_image),
                created_by: $event->created_by,
                created_at: $event->created_at,
            ),
            $events
        );
    }

    // Normalize image file names into public URLs.
    private function normalizeImages(array $images): array
    {
        return array_map(
            fn(Image $image): Image => new Image(
                id: $image->id,
                event_id: $image->event_id,
                file_name: $this->normalizeImagePath($image->file_name) ?? '',
                image_type: $image->image_type,
            ),
            $images
        );
    }

    // Convert one image value to public URL format.
    private function normalizeImagePath(?string $value): ?string
    {
        $trimmed = trim((string)($value ?? ''));
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        return '/assets/media/' . $trimmed;
    }

    // Format session date into short weekday label.
    private function formatDay(string $date): string
    {
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return '';
        }

        return strtoupper((string)date('D', $timestamp));
    }

    // Format start/end time into one compact range.
    private function formatTimeRange(string $startTime, string $endTime): string
    {
        if ($startTime === '' && $endTime === '') {
            return '';
        }

        if ($endTime === '') {
            return substr($startTime, 0, 5);
        }

        return substr($startTime, 0, 5) . '–' . substr($endTime, 0, 5);
    }

    // Resolve location name for one location id.
    private function locationName(int $locationId, array $locations): string
    {
        foreach ($locations as $location) {
            if ((int)($location->id ?? 0) === $locationId) {
                return $location->name;
            }
        }

        return '';
    }

    // Pick the Story ticket label for one session.
    private function sessionPriceLabel(int $sessionId, array $ticketPrices): string
    {
        $regularPrice = null;
        $fallbackPrice = null;

        foreach ($ticketPrices as $ticketPrice) {
            if ((int)$ticketPrice->session_id !== $sessionId) {
                continue;
            }

            $currentPrice = (float)$ticketPrice->price;
            if ((int)$ticketPrice->ticket_type_id === 1) {
                $regularPrice = $currentPrice;
                break;
            }

            if ($fallbackPrice === null || $currentPrice < $fallbackPrice) {
                $fallbackPrice = $currentPrice;
            }
        }

        $price = $regularPrice ?? $fallbackPrice;

        if ($price === null) {
            return '';
        }

        if ($price <= 0) {
            return 'Pay as you like';
        }

        return '€' . number_format($price, 2);
    }

    // Split one rich paragraph string into two text blocks.
    private function splitIntoTwoParagraphs(string $value): array
    {
        $parts = preg_split('/\R\R+/', trim($value)) ?: [];
        return [
            (string)($parts[0] ?? ''),
            (string)($parts[1] ?? ''),
        ];
    }

    // Split one rich paragraph string into three text blocks.
    private function splitIntoThreeParagraphs(string $value): array
    {
        $parts = preg_split('/\R\R+/', trim($value)) ?: [];
        return [
            (string)($parts[0] ?? ''),
            (string)($parts[1] ?? ''),
            (string)($parts[2] ?? ''),
        ];
    }

    // Decode optional JSON payload stored in page_sections.content.
    private function decodePayload(?string $content): array
    {
        $text = trim((string)($content ?? ''));
        if ($text === '' || ($text[0] ?? '') !== '{') {
            return [];
        }

        $decoded = json_decode($text, true);
        return is_array($decoded) ? $decoded : [];
    }

    // Join non-empty content blocks using paragraph spacing.
    private function joinParagraphs(string ...$values): string
    {
        $parts = array_values(array_filter($values, static fn(string $value): bool => trim($value) !== ''));
        return implode("\n\n", $parts);
    }

    // Build admin card view models from Story events.
    private function buildAdminCardsFromEvents(array $events): array
    {
        $cards = [];

        foreach ($events as $event) {
            if (!$event instanceof Event || $event->id === null || $event->id <= 0) {
                continue;
            }

            $sessions = $this->storyRepository->findSessionsByEventId((int)$event->id);
            $locations = $this->storyRepository->findLocationsByEventId((int)$event->id);
            $ticketPrices = $this->storyRepository->findTicketPricesByEventId((int)$event->id);
            $firstSession = isset($sessions[0]) ? $sessions[0] : null;

            $cards[] = new StoryAdminCardViewModel(
                title: $event->title,
                meta: (string)($event->description ?? ''),
                price: $firstSession instanceof Session
                    ? $this->sessionPriceLabel((int)$firstSession->id, $ticketPrices)
                    : '',
                time: $firstSession instanceof Session
                    ? $this->formatTimeRange($firstSession->start_time, $firstSession->end_time)
                    : '',
                location: $firstSession instanceof Session
                    ? $this->locationName((int)$firstSession->location_id, $locations)
                    : '',
                image: (string)($this->normalizeImagePath($event->hero_image) ?? ''),
                href: '/stories/' . $event->slug,
            );
        }

        return $cards;
    }
}
