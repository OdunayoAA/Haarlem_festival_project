<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Models\Event;
use App\Models\Image;
use App\Models\PageSection;
use App\Models\SessionWithLocation;
use App\Models\TicketPrice;
use App\Services\Story\IStoryService;
use App\Services\Story\StoryService;
use App\ViewModels\Story\StoryCardViewModel;
use App\ViewModels\Story\StoryDetailPageViewModel;
use App\ViewModels\Story\StoryGalleryImageViewModel;
use App\ViewModels\Story\StoryHighlightCardViewModel;
use App\ViewModels\Story\StoryLandingPageViewModel;
use App\ViewModels\Story\StorySessionViewModel;
use Exception;

final class StoryController extends Controller
{
    public function __construct(
        private ?IStoryService $storyService = null,
    ) {
        $this->storyService = $storyService ?? new StoryService();
    }

    public function index(array $vars = []): void
    {
        try {
            $page = $this->storyService->getLandingPage();

            if ($page === null || $page->id === null) {
                $this->renderNotFound('Story page not found.');
                return;
            }

            $sections = $this->storyService->getSectionsForPage($page->id);
            $events = $this->storyService->getStoryEvents();

            $viewModel = $this->buildLandingPageViewModel($sections, $events);

            $this->view('story/index', ['viewModel' => $viewModel]);
        } catch (Exception $exception) {
            $this->renderInternalError($exception->getMessage());
        }
    }

    public function detail(array $vars = []): void
    {
        try {
            $slug = trim((string) ($vars['slug'] ?? ''));

            if ($slug === '') {
                $this->renderNotFound('Story not found.');
                return;
            }

            $event = $this->storyService->getEventBySlug($slug);

            if ($event === null || $event->id === null) {
                $this->renderNotFound('Story not found.');
                return;
            }

            $page = $this->storyService->getPageByEventId($event->id);

            if ($page === null || $page->id === null) {
                $this->renderNotFound('Story page not found.');
                return;
            }

            $sections = $this->storyService->getSectionsForPage($page->id);
            $sessions = $this->storyService->getSessionsForEvent($event->id);
            $prices = $this->storyService->getPricesForEvent($event->id);
            $images = $this->storyService->getImagesForEvent($event->id);

            $viewModel = $this->buildDetailPageViewModel(
                $event,
                $sections,
                $sessions,
                $prices,
                $images
            );

            $this->view('story/detail', ['viewModel' => $viewModel]);
        } catch (Exception $exception) {
            $this->renderInternalError($exception->getMessage());
        }
    }

    /**
     * @param PageSection[] $sections
     * @param Event[] $events
     */
    private function buildLandingPageViewModel(array $sections, array $events): StoryLandingPageViewModel
    {
        $heroSection = $this->findFirstSection($sections, 'hero_banner');
        $aboutSection = $this->findFirstSection($sections, 'about_section');
        $cardsSection = $this->findFirstSection($sections, 'story_cards');

        $heroContent = $this->decodeJsonContent($heroSection?->content);
        $aboutContent = $this->decodeJsonContent($aboutSection?->content);
        $cardsContent = $this->decodeJsonContent($cardsSection?->content);

        $cards = [];

        foreach ($events as $event) {
            if ($event->id === null) {
                continue;
            }

            $sessions = $this->storyService->getSessionsForEvent($event->id);
            $prices = $this->storyService->getPricesForEvent($event->id);
            $images = $this->storyService->getImagesForEvent($event->id);

            $firstSession = $sessions[0] ?? null;
            $cardImage = $this->firstImageOfType($images, 'card_image');

            $cards[] = new StoryCardViewModel(
                eventId: $event->id,
                title: $event->title,
                href: '/stories/' . $event->slug,
                meta: (string) ($event->description ?? ''),
                time: $firstSession instanceof SessionWithLocation
                    ? $this->formatTimeRange($firstSession->startTime, $firstSession->endTime)
                    : '',
                location: $firstSession instanceof SessionWithLocation
                    ? $firstSession->locationName
                    : '',
                price: $this->formatPriceLabel($prices),
                image: $cardImage !== null ? $this->normalizeImagePath($cardImage->fileName) : '',
                imageAlt: $cardImage?->altText ?? '',
                actionLabel: (string) ($cardsContent['cardActionLabel'] ?? ''),
            );
        }

        [$aboutParagraphOne, $aboutParagraphTwo] = $this->extractParagraphs(
            $aboutContent,
            (string) ($aboutSection?->content ?? '')
        );

        return new StoryLandingPageViewModel(
            heroEyebrow: (string) ($heroContent['eyebrow'] ?? ''),
            heroTitle: (string) ($heroSection?->title ?? ''),
            heroSubline: (string) ($heroContent['subline'] ?? ''),
            heroSubtitle: (string) ($heroContent['subtitle'] ?? ''),
            heroImage: $this->normalizeImagePath((string) ($heroSection?->imageUrl ?? '')),
            heroImageAlt: (string) ($heroContent['imageAlt'] ?? ''),

            aboutChipLabel: (string) ($aboutContent['chipLabel'] ?? ''),
            aboutTitle: (string) ($aboutSection?->title ?? ''),
            aboutBody: $this->joinParagraphs($aboutParagraphOne, $aboutParagraphTwo),
            aboutParagraphOne: $aboutParagraphOne,
            aboutParagraphTwo: $aboutParagraphTwo,
            aboutImage: $this->normalizeImagePath((string) ($aboutSection?->imageUrl ?? '')),
            aboutImageAlt: (string) ($aboutContent['mainImageAlt'] ?? ''),
            aboutMainImageCaption: (string) ($aboutContent['mainImageCaption'] ?? ''),
            aboutButtonLabel: (string) ($aboutContent['buttonLabel'] ?? ''),
            aboutButtonHref: (string) ($aboutContent['buttonHref'] ?? ''),
            aboutSecondaryButtonLabel: (string) ($aboutContent['secondaryButtonLabel'] ?? ''),
            aboutSecondaryButtonHref: (string) ($aboutContent['secondaryButtonHref'] ?? ''),

            aboutGalleryImage1: $this->normalizeImagePath((string) ($aboutContent['galleryImage1'] ?? '')),
            aboutGalleryImage1Alt: (string) ($aboutContent['galleryImage1Alt'] ?? ''),
            aboutGalleryImage2: $this->normalizeImagePath((string) ($aboutContent['galleryImage2'] ?? '')),
            aboutGalleryImage2Alt: (string) ($aboutContent['galleryImage2Alt'] ?? ''),
            aboutGalleryImage3: $this->normalizeImagePath((string) ($aboutContent['galleryImage3'] ?? '')),
            aboutGalleryImage3Alt: (string) ($aboutContent['galleryImage3Alt'] ?? ''),
            aboutGalleryImage4: $this->normalizeImagePath((string) ($aboutContent['galleryImage4'] ?? '')),
            aboutGalleryImage4Alt: (string) ($aboutContent['galleryImage4Alt'] ?? ''),

            aboutExpectTitle: (string) ($aboutContent['expectTitle'] ?? ''),
            aboutExpectBody: (string) ($aboutContent['expectBody'] ?? ''),
            aboutBudgetTitle: (string) ($aboutContent['budgetTitle'] ?? ''),
            aboutBudgetBody: (string) ($aboutContent['budgetBody'] ?? ''),

            cardsIntroTitle: (string) ($cardsSection?->title ?? ''),
            cardsIntroBody: (string) ($cardsContent['introBody'] ?? ''),
            filtersLabel: (string) ($cardsContent['filtersLabel'] ?? ''),
            filters: $this->splitCsv((string) ($cardsContent['filtersCsv'] ?? '')),
            promoTitle: (string) ($cardsContent['promoTitle'] ?? ''),
            promoBody: (string) ($cardsContent['promoBody'] ?? ''),
            promoButtonLabel: (string) ($cardsContent['promoButtonLabel'] ?? ''),
            promoButtonHref: (string) ($cardsContent['promoButtonHref'] ?? ''),
            cards: $cards,
        );
    }

    /**
     * @param PageSection[] $sections
     * @param SessionWithLocation[] $sessions
     * @param TicketPrice[] $prices
     * @param Image[] $images
     */
    private function buildDetailPageViewModel(
        Event $event,
        array $sections,
        array $sessions,
        array $prices,
        array $images
    ): StoryDetailPageViewModel {
        $aboutSection = $this->findFirstSection($sections, 'about_us');
        $leftInfoSection = $this->findFirstSection($sections, 'pricing');
        $rightInfoSection = $this->findFirstSection($sections, 'sessions_timing');
        $gallerySection = $this->findFirstSection($sections, 'gallery');

        $aboutContent = $this->decodeJsonContent($aboutSection?->content);
        $leftInfoContent = $this->decodeJsonContent($leftInfoSection?->content);
        $galleryContent = $this->decodeJsonContent($gallerySection?->content);

        $highlightCards = [];
        $highlightRows = $galleryContent['highlightCards'] ?? [];

        if (is_array($highlightRows)) {
            foreach ($highlightRows as $row) {
                if (!is_array($row)) {
                    continue;
                }

                $highlightCards[] = new StoryHighlightCardViewModel(
                    image: $this->normalizeImagePath((string) ($row['image'] ?? '')),
                    title: trim((string) ($row['title'] ?? '')),
                    body: trim((string) ($row['body'] ?? '')),
                );
            }
        }

        $sessionViewModels = [];
        foreach ($sessions as $session) {
            $sessionViewModels[] = new StorySessionViewModel(
                day: $this->formatDate($session->sessionDate),
                time: $this->formatTimeRange($session->startTime, $session->endTime),
                language: (string) ($session->language ?? ''),
                location: $session->locationName,
                price: $this->formatPriceLabel($prices),
                remarks: (string) ($session->remarks ?? ''),
            );
        }

        $galleryImages = [];

        $gallery1 = $this->firstImageOfType($images, 'gallery_1');
        $gallery2 = $this->firstImageOfType($images, 'gallery_2');
        $gallery3 = $this->firstImageOfType($images, 'gallery_3');

        if ($gallery1 !== null) {
            $galleryImages[] = new StoryGalleryImageViewModel(
                image: $this->normalizeImagePath($gallery1->fileName),
                caption: (string) ($galleryContent['galleryImage1Caption'] ?? ''),
                altText: $gallery1->altText ?? '',
            );
        }

        if ($gallery2 !== null) {
            $galleryImages[] = new StoryGalleryImageViewModel(
                image: $this->normalizeImagePath($gallery2->fileName),
                caption: (string) ($galleryContent['galleryImage2Caption'] ?? ''),
                altText: $gallery2->altText ?? '',
            );
        }

        if ($gallery3 !== null) {
            $galleryImages[] = new StoryGalleryImageViewModel(
                image: $this->normalizeImagePath($gallery3->fileName),
                caption: (string) ($galleryContent['galleryImage3Caption'] ?? ''),
                altText: $gallery3->altText ?? '',
            );
        }

        $heroImage = $event->hero_image;
        $heroImageAlt = '';

        $detailHeroImage = $this->firstImageOfType($images, 'detail_hero');
        if ($detailHeroImage !== null) {
            $heroImage = $detailHeroImage->fileName;
            $heroImageAlt = $detailHeroImage->altText ?? '';
        }

        $normalizedEvent = new Event(
            id: $event->id,
            event_type_id: $event->event_type_id,
            title: $event->title,
            slug: $event->slug,
            description: $event->description,
            hero_image: $this->normalizeImagePath((string) ($heroImage ?? '')),
            created_by: $event->created_by,
            created_at: $event->created_at,
        );

        return new StoryDetailPageViewModel(
            event: $normalizedEvent,
            heroImageAlt: $heroImageAlt,

            backLabel: (string) ($aboutContent['backLabel'] ?? ''),
            backHref: (string) ($aboutContent['backHref'] ?? ''),

            heroParagraphOne: (string) ($aboutContent['paragraphOne'] ?? ''),
            heroParagraphTwo: (string) ($aboutContent['paragraphTwo'] ?? ''),
            heroParagraphThree: (string) ($aboutContent['paragraphThree'] ?? ''),
            heroImageCaption: (string) ($aboutContent['imageCaption'] ?? ''),
            reserveLabel: (string) ($aboutContent['reserveLabel'] ?? ''),
            reserveHref: (string) ($aboutContent['reserveHref'] ?? ''),

            leftInfoTitle: (string) ($leftInfoSection?->title ?? ''),
            leftInfoBody: (string) ($leftInfoContent['body'] ?? ''),
            leftInfoNote: (string) ($leftInfoContent['note'] ?? ''),

            rightInfoTitle: (string) ($rightInfoSection?->title ?? ''),
            rightInfoBody: (string) ($rightInfoSection?->content ?? ''),

            highlightsTitle: (string) ($galleryContent['highlightsTitle'] ?? ''),
            highlightCards: $highlightCards,

            mediaLeftTitle: (string) ($galleryContent['mediaLeftTitle'] ?? ''),
            mediaLeftImage: $this->normalizeImagePath((string) ($galleryContent['mediaLeftImage'] ?? '')),
            mediaLeftImageAlt: (string) ($galleryContent['mediaLeftImageAlt'] ?? ''),
            previewTitle: (string) ($galleryContent['previewTitle'] ?? ''),
            previewMeta: (string) ($galleryContent['previewMeta'] ?? ''),
            previewTipPrimary: (string) ($galleryContent['previewTipPrimary'] ?? ''),
            previewTipSecondary: (string) ($galleryContent['previewTipSecondary'] ?? ''),
            previewPlayLabel: (string) ($galleryContent['previewPlayLabel'] ?? ''),

            mediaRightTitle: (string) ($galleryContent['mediaRightTitle'] ?? ''),
            mediaRightImage: $this->normalizeImagePath((string) ($galleryContent['mediaRightImage'] ?? '')),
            mediaRightImageAlt: (string) ($galleryContent['mediaRightImageAlt'] ?? ''),
            scheduleIntro: (string) ($galleryContent['scheduleIntro'] ?? ''),
            scheduleNote: (string) ($galleryContent['scheduleNote'] ?? ''),

            scheduleDayLabel: (string) ($galleryContent['scheduleDayLabel'] ?? ''),
            scheduleTimeLabel: (string) ($galleryContent['scheduleTimeLabel'] ?? ''),
            scheduleLanguageLabel: (string) ($galleryContent['scheduleLanguageLabel'] ?? ''),
            scheduleLocationLabel: (string) ($galleryContent['scheduleLocationLabel'] ?? ''),
            schedulePriceLabel: (string) ($galleryContent['schedulePriceLabel'] ?? ''),
            scheduleActionLabel: (string) ($galleryContent['scheduleActionLabel'] ?? ''),

            sessions: $sessionViewModels,

            galleryTitle: (string) ($gallerySection?->title ?? ''),
            galleryImages: $galleryImages,
        );
    }

    /**
     * @param PageSection[] $sections
     */
    private function findFirstSection(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $sectionType) {
                return $section;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeJsonContent(?string $content): array
    {
        $text = trim((string) $content);

        if ($text === '' || !str_starts_with($text, '{')) {
            return [];
        }

        $decoded = json_decode($text, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @return array{0:string,1:string}
     */
    private function extractParagraphs(array $content, string $fallback): array
    {
        $paragraphOne = trim((string) ($content['paragraphOne'] ?? ''));
        $paragraphTwo = trim((string) ($content['paragraphTwo'] ?? ''));

        if ($paragraphOne !== '' || $paragraphTwo !== '') {
            return [$paragraphOne, $paragraphTwo];
        }

        $parts = preg_split('/\R\R+/', trim($fallback)) ?: [];

        return [
            trim((string) ($parts[0] ?? '')),
            trim((string) ($parts[1] ?? '')),
        ];
    }

    private function joinParagraphs(string $first, string $second): string
    {
        $parts = array_filter([$first, $second], fn(string $value): bool => trim($value) !== '');

        return implode("\n\n", $parts);
    }

    /**
     * @return string[]
     */
    private function splitCsv(string $value): array
    {
        $parts = array_map('trim', explode(',', $value));

        return array_values(array_filter($parts, fn(string $part): bool => $part !== ''));
    }

    /**
     * @param Image[] $images
     */
    private function firstImageOfType(array $images, string $type): ?Image
    {
        foreach ($images as $image) {
            if ($image->imageType === $type) {
                return $image;
            }
        }

        return null;
    }

    /**
     * @param TicketPrice[] $prices
     */
    private function formatPriceLabel(array $prices): string
    {
        $regularPrice = null;
        $fallbackPrice = null;

        foreach ($prices as $price) {
            $currentPrice = $price->finalPrice();

            if ($price->ticketTypeId === 1) {
                $regularPrice = $currentPrice;
                break;
            }

            if ($fallbackPrice === null || $currentPrice < $fallbackPrice) {
                $fallbackPrice = $currentPrice;
            }
        }

        $amount = $regularPrice ?? $fallbackPrice;

        if ($amount === null) {
            return '';
        }

        if ($amount <= 0) {
            return '';
        }

        return '€' . number_format($amount, 2);
    }

    private function normalizeImagePath(string $value): string
    {
        $trimmed = trim($value);

        if ($trimmed === '') {
            return '';
        }

        if (str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        return '/assets/media/' . $trimmed;
    }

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

    private function formatDate(string $date): string
    {
        $timestamp = strtotime($date);

        if ($timestamp === false) {
            return $date;
        }

        return date('D d M', $timestamp);
    }

    private function renderNotFound(string $message): void
    {
        http_response_code(404);
        $this->error($message);
        $this->view('Shared/error');
    }

    private function renderInternalError(string $message): void
    {
        http_response_code(500);
        $this->error($message);
        $this->view('Shared/error');
    }
}