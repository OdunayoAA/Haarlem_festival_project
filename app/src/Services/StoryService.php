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
use App\ViewModels\Story\StoryLandingPageViewModel;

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
            $payloadCards = $this->buildCardsFromPayload($cardsPayload['cards'] ?? []);

            $aboutParagraphOne = (string)($aboutPayload['paragraphOne'] ?? '');
            $aboutParagraphTwo = (string)($aboutPayload['paragraphTwo'] ?? '');
            $aboutBody = $this->joinParagraphs($aboutParagraphOne, $aboutParagraphTwo);
            if ($aboutBody === '') {
                $aboutBody = (string)($about?->content ?? '');
                [$aboutParagraphOne, $aboutParagraphTwo] = $this->splitIntoTwoParagraphs($aboutBody);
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
                storyCards: $payloadCards,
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

            $images = $this->normalizeImages($this->storyRepository->findImagesByEventId((int)$event->id));

            $about = $this->firstSection($sections, 'about_us');
            $rightInfo = $this->firstSection($sections, 'sessions_timing');
            $leftInfo = $this->firstSection($sections, 'pricing');
            $gallery = $this->firstSection($sections, 'gallery');
            $aboutPayload = $this->decodePayload($about?->content);
            $leftInfoPayload = $this->decodePayload($leftInfo?->content);
            $galleryPayload = $this->decodePayload($gallery?->content);

            $highlightCards = $this->buildDetailHighlightCards($galleryPayload['highlightCards'] ?? []);
            $galleryImages = $this->buildDetailGalleryImages(
                $images,
                [
                    (string)($galleryPayload['galleryImage1Caption'] ?? ''),
                    (string)($galleryPayload['galleryImage2Caption'] ?? ''),
                    (string)($galleryPayload['galleryImage3Caption'] ?? ''),
                ]
            );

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
                backLabel: (string)($aboutPayload['backLabel'] ?? ''),
                backHref: (string)($aboutPayload['backHref'] ?? ''),
                heroParagraphOne: (string)($aboutPayload['paragraphOne'] ?? ''),
                heroParagraphTwo: (string)($aboutPayload['paragraphTwo'] ?? ''),
                heroParagraphThree: (string)($aboutPayload['paragraphThree'] ?? ''),
                heroImageCaption: (string)($aboutPayload['imageCaption'] ?? ''),
                reserveLabel: (string)($aboutPayload['reserveLabel'] ?? ''),
                reserveHref: (string)($aboutPayload['reserveHref'] ?? ''),
                leftInfoTitle: (string)($leftInfo?->title ?? ''),
                leftInfoBody: (string)($leftInfoPayload['body'] ?? ''),
                leftInfoNote: (string)($leftInfoPayload['note'] ?? ''),
                rightInfoTitle: (string)($rightInfo?->title ?? ''),
                rightInfoBody: (string)($rightInfo?->content ?? ''),
                highlightsTitle: (string)($galleryPayload['highlightsTitle'] ?? ''),
                highlightCards: $highlightCards,
                mediaLeftTitle: (string)($galleryPayload['mediaLeftTitle'] ?? ''),
                mediaLeftImage: (string)($this->normalizeImagePath((string)($galleryPayload['mediaLeftImage'] ?? '')) ?? ''),
                previewTitle: (string)($galleryPayload['previewTitle'] ?? ''),
                previewMeta: (string)($galleryPayload['previewMeta'] ?? ''),
                previewTipPrimary: (string)($galleryPayload['previewTipPrimary'] ?? ''),
                previewTipSecondary: (string)($galleryPayload['previewTipSecondary'] ?? ''),
                mediaRightTitle: (string)($galleryPayload['mediaRightTitle'] ?? ''),
                mediaRightImage: (string)($this->normalizeImagePath((string)($galleryPayload['mediaRightImage'] ?? '')) ?? ''),
                scheduleIntro: (string)($galleryPayload['scheduleIntro'] ?? ''),
                scheduleDay: (string)($galleryPayload['scheduleDay'] ?? ''),
                scheduleTime: (string)($galleryPayload['scheduleTime'] ?? ''),
                scheduleShow: (string)($galleryPayload['scheduleShow'] ?? ''),
                scheduleLang: (string)($galleryPayload['scheduleLang'] ?? ''),
                schedulePrice: (string)($galleryPayload['schedulePrice'] ?? ''),
                scheduleNote: (string)($galleryPayload['scheduleNote'] ?? ''),
                galleryTitle: (string)($gallery?->title ?? ''),
                galleryImages: $galleryImages,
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
                highlightsIntroBody: $landing->cardsIntroBody,
                highlightsFiltersLabel: $landing->highlightsFiltersLabel,
                highlightsFiltersCsv: $landing->highlightsFiltersCsv,
                promoTitle: $landing->promoTitle,
                promoButtonLabel: $landing->promoButtonLabel,
                promoButtonHref: $landing->promoButtonHref,
                promoBody: $landing->promoBody,
                storyCards: $landing->storyCards,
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

            $eventOptions = $this->buildAdminDetailEventOptions();

            return new StoryAdminDetailViewModel(
                title: 'Story CMS',
                css: '/css/story/story_edit.css',
                csrf: \App\Framework\Csrf::token(),
                eventId: $eventId,
                eventOptions: $eventOptions,
                detailBackLabel: $detail->backLabel,
                detailBackHref: $detail->backHref,
                detailTitle: $detail->event->title,
                detailParagraphOne: $detail->heroParagraphOne,
                detailParagraphTwo: $detail->heroParagraphTwo,
                detailParagraphThree: $detail->heroParagraphThree,
                detailImageUrl: (string)($detail->event->hero_image ?? ''),
                detailImageCaption: $detail->heroImageCaption,
                detailReserveLabel: $detail->reserveLabel,
                detailReserveHref: $detail->reserveHref,
                detailInfoLeftTitle: $detail->leftInfoTitle,
                detailInfoLeftBody: $detail->leftInfoBody,
                detailInfoLeftNote: $detail->leftInfoNote,
                detailInfoRightTitle: $detail->rightInfoTitle,
                detailInfoRightBody: $detail->rightInfoBody,
                detailHighlightsTitle: $detail->highlightsTitle,
                detailHighlightCard1Title: (string)($detail->highlightCards[0]['title'] ?? ''),
                detailHighlightCard1Body: (string)($detail->highlightCards[0]['body'] ?? ''),
                detailHighlightCard1Image: (string)($detail->highlightCards[0]['image'] ?? ''),
                detailHighlightCard2Title: (string)($detail->highlightCards[1]['title'] ?? ''),
                detailHighlightCard2Body: (string)($detail->highlightCards[1]['body'] ?? ''),
                detailHighlightCard2Image: (string)($detail->highlightCards[1]['image'] ?? ''),
                detailHighlightCard3Title: (string)($detail->highlightCards[2]['title'] ?? ''),
                detailHighlightCard3Body: (string)($detail->highlightCards[2]['body'] ?? ''),
                detailHighlightCard3Image: (string)($detail->highlightCards[2]['image'] ?? ''),
                detailMediaLeftTitle: $detail->mediaLeftTitle,
                detailMediaLeftImage: $detail->mediaLeftImage,
                detailPreviewTitle: $detail->previewTitle,
                detailPreviewMeta: $detail->previewMeta,
                detailPreviewTipPrimary: $detail->previewTipPrimary,
                detailPreviewTipSecondary: $detail->previewTipSecondary,
                detailMediaRightTitle: $detail->mediaRightTitle,
                detailMediaRightImage: $detail->mediaRightImage,
                detailScheduleIntro: $detail->scheduleIntro,
                detailScheduleDay: $detail->scheduleDay,
                detailScheduleTime: $detail->scheduleTime,
                detailScheduleShow: $detail->scheduleShow,
                detailScheduleLang: $detail->scheduleLang,
                detailSchedulePrice: $detail->schedulePrice,
                detailScheduleNote: $detail->scheduleNote,
                detailGalleryTitle: $detail->galleryTitle,
                detailGalleryImage1Caption: (string)($detail->galleryImages[0]['caption'] ?? ''),
                detailGalleryImage2Caption: (string)($detail->galleryImages[1]['caption'] ?? ''),
                detailGalleryImage3Caption: (string)($detail->galleryImages[2]['caption'] ?? ''),
            );
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to load Story admin detail');
        }
    }

    // Build Story event options used by detail CMS event selector.
    private function buildAdminDetailEventOptions(): array
    {
        $events = $this->storyRepository->findLandingEvents();
        $result = [];

        foreach ($events as $event) {
            if (!$event instanceof Event || $event->id === null || $event->id <= 0) {
                continue;
            }

            $result[] = [
                'id' => (int)$event->id,
                'title' => trim((string)$event->title),
            ];
        }

        return $result;
    }

    // Build highlight cards used in Story detail page.
    private function buildDetailHighlightCards(mixed $cards): array
    {
        if (!is_array($cards)) {
            return [];
        }

        $result = [];
        foreach ($cards as $card) {
            if (!is_array($card)) {
                continue;
            }

            $image = (string)($this->normalizeImagePath((string)($card['image'] ?? '')) ?? '');
            $title = trim((string)($card['title'] ?? ''));
            $body = trim((string)($card['body'] ?? ''));

            if ($image === '' && $title === '' && $body === '') {
                continue;
            }

            $result[] = [
                'image' => $image,
                'title' => $title,
                'body' => $body,
            ];
        }

        return $result;
    }

    // Build gallery image list with captions for Story detail page.
    private function buildDetailGalleryImages(array $images, array $captions): array
    {
        $result = [];

        for ($index = 0; $index < 3; $index++) {
            $image = $images[$index] ?? null;
            if (!$image instanceof Image || trim((string)$image->file_name) === '') {
                continue;
            }

            $result[] = [
                'image' => (string)$image->file_name,
                'caption' => trim((string)($captions[$index] ?? '')),
            ];
        }

        return $result;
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

    // Build card view models from JSON payload rows in page_sections.content.
    private function buildCardsFromPayload(mixed $cards): array
    {
        if (!is_array($cards)) {
            return [];
        }

        $result = [];
        foreach ($cards as $card) {
            if (!is_array($card)) {
                continue;
            }

            $title = trim((string)($card['title'] ?? ''));
            $meta = trim((string)($card['meta'] ?? ''));
            $price = trim((string)($card['price'] ?? ''));
            $time = trim((string)($card['time'] ?? ''));
            $location = trim((string)($card['location'] ?? ''));
            $href = trim((string)($card['href'] ?? ''));

            $image = $this->normalizeImagePath((string)($card['image'] ?? ''));
            if ($title === '' && $meta === '' && $price === '' && $time === '' && $location === '' && ($image === null || $image === '')) {
                continue;
            }

            $result[] = new StoryAdminCardViewModel(
                title: $title,
                meta: $meta,
                price: $price,
                time: $time,
                location: $location,
                image: (string)($image ?? ''),
                href: $href,
            );
        }

        return $result;
    }
}
