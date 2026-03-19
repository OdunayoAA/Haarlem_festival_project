<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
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
use RuntimeException;
use Throwable;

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
            $page = $this->storyService->getLandingPageWithSections();

            if ($page === null || $page->id === null) {
                $this->renderNotFound('Story landing page not found.');
                return;
            }

            $this->view('story/index', [
                'viewModel' => $this->buildLandingViewModel($page),
            ]);
        } catch (RuntimeException $exception) {
            $this->renderInternalError($exception->getMessage());
        } catch (Throwable $exception) {
            error_log((string) $exception);
            $this->renderInternalError('Something went wrong. Please try again.');
        }
    }

    public function detail(array $vars = []): void
    {
        $slug = trim((string) ($vars['slug'] ?? ''));

        if ($slug === '') {
            $this->renderNotFound('Story event not found.');
            return;
        }

        try {
            $event = $this->storyService->getEventBySlug($slug);

            if ($event === null || $event->id === null) {
                $this->renderNotFound('Story event not found.');
                return;
            }

            $page = $this->storyService->getPageByEventId($event->id);

            if ($page === null || $page->id === null) {
                $this->renderNotFound('Story detail page not found.');
                return;
            }

            $this->view('story/detail', [
                'viewModel' => $this->buildDetailViewModel($event, $page),
            ]);
        } catch (RuntimeException $exception) {
            $this->renderInternalError($exception->getMessage());
        } catch (Throwable $exception) {
            error_log((string) $exception);
            $this->renderInternalError('Something went wrong. Please try again.');
        }
    }

    private function buildLandingViewModel(Page $page): StoryLandingPageViewModel
    {
        $heroSection = $this->findFirstSection($page->sections, 'hero_banner');
        $aboutSection = $this->findFirstSection($page->sections, 'about_section');
        $cardsSection = $this->findFirstSection($page->sections, 'story_cards');

        $heroContent = $this->decodePayload($heroSection?->content);
        $aboutContent = $this->decodePayload($aboutSection?->content);
        $cardsContent = $this->decodePayload($cardsSection?->content);

        return new StoryLandingPageViewModel(
            heroEyebrow: $this->stringValue($heroContent['eyebrow'] ?? null),
            heroTitle: $this->stringValue($heroSection?->title),
            heroSubline: $this->stringValue($heroContent['subline'] ?? null),
            heroSubtitle: $this->resolveTextContent($heroSection, 'subtitle'),
            heroImage: $this->normalizeImagePath($heroSection?->imageUrl),
            heroImageAlt: $this->stringValue($heroContent['imageAlt'] ?? $heroSection?->title),
            aboutChipLabel: $this->stringValue($aboutContent['chipLabel'] ?? $aboutSection?->labelText),
            aboutTitle: $this->stringValue($aboutSection?->title),
            aboutBody: $this->firstNonEmpty([
                $this->stringValue($aboutContent['body'] ?? null),
                $this->stringValue($aboutSection?->content),
            ]),
            aboutParagraphOne: $this->stringValue($aboutContent['paragraphOne'] ?? null),
            aboutParagraphTwo: $this->stringValue($aboutContent['paragraphTwo'] ?? null),
            aboutImage: $this->normalizeImagePath($aboutSection?->imageUrl),
            aboutImageAlt: $this->stringValue($aboutContent['imageAlt'] ?? $aboutSection?->title),
            aboutMainImageCaption: $this->stringValue($aboutContent['mainImageCaption'] ?? null),
            aboutButtonLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['buttonLabel'] ?? null),
                $this->stringValue($aboutSection?->buttonText),
            ]),
            aboutButtonHref: $this->firstNonEmpty([
                $this->stringValue($aboutContent['buttonHref'] ?? null),
                $this->stringValue($aboutSection?->buttonUrl),
            ]),
            aboutSecondaryButtonLabel: $this->stringValue($aboutContent['secondaryButtonLabel'] ?? null),
            aboutSecondaryButtonHref: $this->stringValue($aboutContent['secondaryButtonHref'] ?? null),
            aboutGalleryImage1: $this->normalizeImagePath($aboutContent['galleryImage1'] ?? null),
            aboutGalleryImage1Alt: $this->stringValue($aboutContent['galleryImage1Alt'] ?? null),
            aboutGalleryImage2: $this->normalizeImagePath($aboutContent['galleryImage2'] ?? null),
            aboutGalleryImage2Alt: $this->stringValue($aboutContent['galleryImage2Alt'] ?? null),
            aboutGalleryImage3: $this->normalizeImagePath($aboutContent['galleryImage3'] ?? null),
            aboutGalleryImage3Alt: $this->stringValue($aboutContent['galleryImage3Alt'] ?? null),
            aboutGalleryImage4: $this->normalizeImagePath($aboutContent['galleryImage4'] ?? null),
            aboutGalleryImage4Alt: $this->stringValue($aboutContent['galleryImage4Alt'] ?? null),
            aboutExpectTitle: $this->stringValue($aboutContent['expectTitle'] ?? null),
            aboutExpectBody: $this->stringValue($aboutContent['expectBody'] ?? null),
            aboutBudgetTitle: $this->stringValue($aboutContent['budgetTitle'] ?? null),
            aboutBudgetBody: $this->stringValue($aboutContent['budgetBody'] ?? null),
            cardsIntroTitle: $this->stringValue($cardsSection?->title),
            cardsIntroBody: $this->stringValue($cardsContent['introBody'] ?? null),
            filtersLabel: $this->stringValue($cardsContent['filtersLabel'] ?? null),
            filters: $this->csvValues($cardsContent['filtersCsv'] ?? null),
            promoTitle: $this->stringValue($cardsContent['promoTitle'] ?? null),
            promoBody: $this->stringValue($cardsContent['promoBody'] ?? null),
            promoButtonLabel: $this->stringValue($cardsContent['promoButtonLabel'] ?? null),
            promoButtonHref: $this->stringValue($cardsContent['promoButtonHref'] ?? null),
            cards: $this->buildLandingCards($cardsContent),
        );
    }

    private function buildDetailViewModel(Event $event, Page $page): StoryDetailPageViewModel
    {
        $heroSection = $this->findFirstSection($page->sections, 'hero');
        $aboutSection = $this->findFirstSection($page->sections, 'about_us');
        $gallerySection = $this->findFirstSection($page->sections, 'gallery');
        $heroContent = $this->decodePayload($heroSection?->content);
        $aboutContent = $this->decodePayload($aboutSection?->content);
        $galleryContent = $this->decodePayload($gallerySection?->content);
        $sessions = $event->id !== null ? $this->storyService->getSessionsForEvent($event->id) : [];
        $prices = $event->id !== null ? $this->storyService->getPricesForEvent($event->id) : [];
        $images = $event->id !== null ? $this->storyService->getImagesForEvent($event->id) : [];

        $resolvedHeroImage = $this->firstNonEmpty([
            $heroSection?->imageUrl,
            $aboutSection?->imageUrl,
            $event->hero_image,
            $this->findImageByType($images, 'detail_hero')?->fileName,
        ]);

        if ($resolvedHeroImage !== '') {
            $event->hero_image = $this->normalizeImagePath($resolvedHeroImage);
        }

        return new StoryDetailPageViewModel(
            event: $event,
            heroImageAlt: $this->firstNonEmpty([
                $this->stringValue($heroContent['imageAlt'] ?? null),
                $this->stringValue($aboutContent['imageAlt'] ?? null),
                $this->stringValue($heroSection?->title),
                $this->stringValue($aboutSection?->title),
                $event->title,
            ]),
            backLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['backLabel'] ?? null),
                'Back',
            ]),
            backHref: $this->firstNonEmpty([
                $this->stringValue($aboutContent['backHref'] ?? null),
                '/stories',
            ]),
            heroParagraphOne: $this->firstNonEmpty([
                $this->stringValue($heroContent['paragraphOne'] ?? null),
                $this->stringValue($heroSection?->subtitle),
                $this->stringValue($aboutContent['paragraphOne'] ?? null),
                $this->stringValue($heroSection?->content),
            ]),
            heroParagraphTwo: $this->firstNonEmpty([
                $this->stringValue($heroContent['paragraphTwo'] ?? null),
                $this->stringValue($aboutContent['paragraphTwo'] ?? null),
            ]),
            heroParagraphThree: $this->firstNonEmpty([
                $this->stringValue($heroContent['paragraphThree'] ?? null),
                $this->stringValue($aboutContent['paragraphThree'] ?? null),
                $this->stringValue($aboutSection?->content),
            ]),
            heroImageCaption: $this->firstNonEmpty([
                $this->stringValue($heroContent['imageCaption'] ?? null),
                $this->stringValue($aboutContent['imageCaption'] ?? null),
            ]),
            reserveLabel: $this->firstNonEmpty([
                $this->stringValue($heroSection?->button_text),
                $this->stringValue($aboutContent['reserveLabel'] ?? null),
                'Reserve',
            ]),
            reserveHref: $this->firstNonEmpty([
                $this->stringValue($heroSection?->button_url),
                $this->stringValue($aboutContent['reserveHref'] ?? null),
                '/stories',
            ]),
            leftInfoTitle: $this->stringValue($aboutContent['leftInfoTitle'] ?? null),
            leftInfoBody: $this->stringValue($aboutContent['leftInfoBody'] ?? null),
            leftInfoNote: $this->stringValue($aboutContent['leftInfoNote'] ?? null),
            rightInfoTitle: $this->stringValue($aboutContent['rightInfoTitle'] ?? null),
            rightInfoBody: $this->stringValue($aboutContent['rightInfoBody'] ?? null),
            highlightsTitle: $this->stringValue($aboutContent['highlightsTitle'] ?? null),
            highlightCards: $this->buildHighlightCards($aboutContent),
            mediaLeftTitle: $this->stringValue($aboutContent['mediaLeftTitle'] ?? null),
            mediaLeftImage: $this->normalizeImagePath($aboutContent['mediaLeftImage'] ?? null),
            mediaLeftImageAlt: $this->stringValue($aboutContent['mediaLeftImageAlt'] ?? null),
            previewTitle: $this->stringValue($aboutContent['previewTitle'] ?? null),
            previewMeta: $this->stringValue($aboutContent['previewMeta'] ?? null),
            previewTipPrimary: $this->stringValue($aboutContent['previewTipPrimary'] ?? null),
            previewTipSecondary: $this->stringValue($aboutContent['previewTipSecondary'] ?? null),
            previewPlayLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['previewPlayLabel'] ?? null),
                'Play preview',
            ]),
            mediaRightTitle: $this->stringValue($aboutContent['mediaRightTitle'] ?? null),
            mediaRightImage: $this->normalizeImagePath($aboutContent['mediaRightImage'] ?? null),
            mediaRightImageAlt: $this->stringValue($aboutContent['mediaRightImageAlt'] ?? null),
            scheduleIntro: $this->stringValue($aboutContent['scheduleIntro'] ?? null),
            scheduleNote: $this->stringValue($aboutContent['scheduleNote'] ?? null),
            scheduleDayLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['scheduleDayLabel'] ?? null),
                'Day',
            ]),
            scheduleTimeLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['scheduleTimeLabel'] ?? null),
                'Time',
            ]),
            scheduleShowLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['scheduleShowLabel'] ?? null),
                'Show',
            ]),
            scheduleLanguageLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['scheduleLanguageLabel'] ?? null),
                'Language',
            ]),
            scheduleLocationLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['scheduleLocationLabel'] ?? null),
                'Location',
            ]),
            schedulePriceLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['schedulePriceLabel'] ?? null),
                'Price',
            ]),
            scheduleActionLabel: $this->firstNonEmpty([
                $this->stringValue($aboutContent['scheduleActionLabel'] ?? null),
                'Reserve',
            ]),
            sessions: $this->buildSessionViewModels($sessions, $prices),
            galleryTitle: $this->firstNonEmpty([
                $this->stringValue($gallerySection?->title),
                $this->stringValue($galleryContent['galleryTitle'] ?? null),
                $this->stringValue($aboutContent['galleryTitle'] ?? null),
            ]),
            galleryImages: $this->buildGalleryImages($galleryContent !== [] ? $galleryContent : $aboutContent, $images),
        );
    }

    /**
     * @param array<string, mixed> $cardsContent
     * @return StoryCardViewModel[]
     */
    private function buildLandingCards(array $cardsContent): array
    {
        $cards = [];
        $legacyCards = is_array($cardsContent['cards'] ?? null) ? $cardsContent['cards'] : [];

        foreach ($this->storyService->getStoryEvents() as $index => $event) {
            if ($event->id === null) {
                continue;
            }

            $page = $this->storyService->getPageByEventId($event->id);
            if ($page === null) {
                continue;
            }

            $aboutSection = $this->findFirstSection($page->sections, 'about_us');
            $aboutContent = $this->decodePayload($aboutSection?->content);
            $legacyCard = $this->resolveLegacyCardOverride($legacyCards, $index, $page, $event);
            $sessions = $this->storyService->getSessionsForEvent($event->id);
            $prices = $this->storyService->getPricesForEvent($event->id);
            $images = $this->storyService->getImagesForEvent($event->id);
            $firstSession = $sessions[0] ?? null;

            $cards[] = new StoryCardViewModel(
                eventId: $event->id,
                title: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['title'] ?? null),
                    $this->stringValue($aboutSection?->title),
                    $event->title,
                ]),
                href: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['href'] ?? null),
                    $page->slug !== null ? '/stories/' . $page->slug : '',
                ]),
                meta: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['meta'] ?? null),
                    $this->stringValue($aboutContent['cardMeta'] ?? null),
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
                    $this->findImageByType($images, 'card_image')?->fileName,
                    $aboutSection?->imageUrl,
                    $event->hero_image,
                ])),
                imageAlt: $this->firstNonEmpty([
                    $this->stringValue($legacyCard['imageAlt'] ?? null),
                    $this->stringValue($aboutContent['imageAlt'] ?? null),
                    $this->stringValue($aboutSection?->title),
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

    /**
     * @param array<int, array<string, mixed>> $legacyCards
     * @return array<string, mixed>
     */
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

    /**
     * @param array<string, mixed> $aboutContent
     * @return StoryHighlightCardViewModel[]
     */
    private function buildHighlightCards(array $aboutContent): array
    {
        $cards = [];

        for ($index = 1; $index <= 3; $index++) {
            $title = $this->stringValue($aboutContent['highlight' . $index . 'Title'] ?? null);
            $body = $this->stringValue($aboutContent['highlight' . $index . 'Body'] ?? null);
            $image = $this->normalizeImagePath($aboutContent['highlight' . $index . 'Image'] ?? null);

            if ($title === '' && $body === '' && $image === '') {
                continue;
            }

            $cards[] = new StoryHighlightCardViewModel(
                image: $image,
                title: $title,
                body: $body,
            );
        }

        return $cards;
    }

    /**
     * @param SessionWithLocation[] $sessions
     * @param TicketPrice[] $prices
     * @return StorySessionViewModel[]
     */
    private function buildSessionViewModels(array $sessions, array $prices): array
    {
        $priceText = $this->formatPriceRange($prices);

        return array_map(
            function (SessionWithLocation $session) use ($priceText): StorySessionViewModel {
                return new StorySessionViewModel(
                    day: $this->formatSessionDay($session),
                    time: $this->formatSessionTime($session),
                    language: $this->stringValue($session->language),
                    location: $this->firstNonEmpty([
                        $session->locationName,
                        trim($session->locationAddress . ' ' . $session->locationCity),
                    ]),
                    price: $priceText,
                    remarks: $this->stringValue($session->remarks),
                );
            },
            $sessions
        );
    }

    /**
     * @param array<string, mixed> $aboutContent
     * @param Image[] $images
     * @return StoryGalleryImageViewModel[]
     */
    private function buildGalleryImages(array $aboutContent, array $images): array
    {
        $galleryImages = [];

        for ($index = 1; $index <= 3; $index++) {
            $image = $this->findImageByType($images, 'gallery_' . $index);
            $path = $this->normalizeImagePath($aboutContent['galleryImage' . $index] ?? $image?->fileName);
            $caption = $this->stringValue($aboutContent['galleryImage' . $index . 'Caption'] ?? null);
            $altText = $this->firstNonEmpty([
                $image?->altText ?? '',
                $caption,
            ]);

            if ($path === '' && $caption === '') {
                continue;
            }

            $galleryImages[] = new StoryGalleryImageViewModel(
                image: $path,
                caption: $caption,
                altText: $altText,
            );
        }

        return $galleryImages;
    }

    /**
     * @param PageSection[] $sections
     */
    private function findFirstSection(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $sectionType && ($section->isVisible ?? true)) {
                return $section;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function decodePayload(?string $value): array
    {
        $trimmed = trim((string) $value);

        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function resolveTextContent(?PageSection $section, string $jsonKey): string
    {
        $payload = $this->decodePayload($section?->content);
        $jsonValue = $this->stringValue($payload[$jsonKey] ?? null);

        if ($jsonValue !== '') {
            return $jsonValue;
        }

        return $this->stringValue($section?->content);
    }

    /**
     * @param Image[] $images
     */
    private function findImageByType(array $images, string $imageType): ?Image
    {
        foreach ($images as $image) {
            if ($image->imageType === $imageType) {
                return $image;
            }
        }

        return null;
    }

    /**
     * @param TicketPrice[] $prices
     */
    private function formatPriceRange(array $prices): string
    {
        if ($prices === []) {
            return '';
        }

        $values = array_map(
            static fn(TicketPrice $price): float => $price->finalPrice(),
            $prices
        );

        $min = min($values);
        $max = max($values);

        if ($min === $max) {
            return 'EUR ' . number_format($min, 2);
        }

        return 'EUR ' . number_format($min, 2) . ' - EUR ' . number_format($max, 2);
    }

    private function formatSessionDay(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? date('D d M', $timestamp) : $session->sessionDate;
    }

    private function formatSessionTime(?SessionWithLocation $session): string
    {
        if ($session === null) {
            return '';
        }

        return substr($session->startTime, 0, 5) . ' - ' . substr($session->endTime, 0, 5);
    }

    /**
     * @param string[]|string|null $value
     * @return string[]
     */
    private function csvValues(array|string|null $value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map(
                fn(mixed $item): string => $this->stringValue($item),
                $value
            ), static fn(string $item): bool => $item !== ''));
        }

        $text = $this->stringValue($value);
        if ($text === '') {
            return [];
        }

        return array_values(array_filter(array_map(
            'trim',
            explode(',', $text)
        ), static fn(string $item): bool => $item !== ''));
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

    /**
     * @param array<int, string|null> $values
     */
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
