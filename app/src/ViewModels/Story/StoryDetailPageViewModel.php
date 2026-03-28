<?php

namespace App\ViewModels\Story;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Story\StoryDetailGalleryContent;
use App\Models\Story\StoryDetailHeroContent;
use App\Models\Story\StoryDetailHighlightsContent;
use App\Models\Story\StoryDetailInfoPanelsContent;
use App\Models\Story\StoryDetailMediaScheduleContent;
use App\Models\Story\StoryDetailPageData;
use App\Models\TicketPrice;

final class StoryDetailPageViewModel
{
    /**
     * @param StoryHighlightCardViewModel[] $highlightCards
     * @param StorySessionViewModel[] $sessions
     * @param StoryGalleryImageViewModel[] $galleryImages
     */
    public function __construct(
        public \App\Models\Event $event,
        public string $heroImage,
        public string $heroImageAlt,
        public string $backLabel,
        public string $backHref,
        public string $heroParagraphOne,
        public string $heroParagraphTwo,
        public string $heroParagraphThree,
        public string $heroImageCaption,
        public string $reserveLabel,
        public string $reserveHref,
        public string $leftInfoTitle,
        public string $leftInfoBody,
        public string $leftInfoNote,
        public string $rightInfoTitle,
        public string $rightInfoBody,
        public string $highlightsTitle,
        public array $highlightCards,
        public string $mediaLeftTitle,
        public string $mediaLeftImage,
        public string $mediaLeftImageAlt,
        public string $previewVideo,
        public string $previewTitle,
        public string $previewMeta,
        public string $previewTipPrimary,
        public string $previewTipSecondary,
        public string $mediaRightTitle,
        public string $scheduleIntro,
        public string $scheduleNote,
        public string $scheduleDayLabel,
        public string $scheduleTimeLabel,
        public string $scheduleShowLabel,
        public string $scheduleLanguageLabel,
        public string $schedulePriceLabel,
        public string $scheduleActionLabel,
        public array $sessions,
        public string $galleryTitle,
        public array $galleryImages,
        public Page $page,
        public string $css = '/css/story/detailPage.css',
        public string $mainClass = 'story-detail',
        public string $viewFolder = 'story',
        public string $title = 'Story Detail - Haarlem Festival',
    ) {}

    // Maps the typed Story detail data into the render-ready detail page viewmodel.
    public static function fromData(StoryDetailPageData $data): self
    {
        $heroSection = self::findFirstSection($data->page->sections, 'hero');
        $infoPanelsSection = self::findFirstSection($data->page->sections, 'story_info_panels');
        $highlightsSection = self::findFirstSection($data->page->sections, 'story_highlights');
        $mediaScheduleSection = self::findFirstSection($data->page->sections, 'story_media_schedule');
        $gallerySection = self::findFirstSection($data->page->sections, 'gallery');

        $heroContent = StoryDetailHeroContent::fromPayload(self::decodePayload($heroSection?->content));
        $infoPanelsContent = StoryDetailInfoPanelsContent::fromPayload(self::decodePayload($infoPanelsSection?->content));
        $highlightsContent = StoryDetailHighlightsContent::fromPayload(self::decodePayload($highlightsSection?->content));
        $mediaScheduleContent = StoryDetailMediaScheduleContent::fromPayload(self::decodePayload($mediaScheduleSection?->content));
        $galleryContent = StoryDetailGalleryContent::fromPayload(self::decodePayload($gallerySection?->content));

        $event = $data->event;
        $defaultCartHref = self::eventCartHref((int) ($event->id ?? 0));

        return new self(
            event: $event,
            heroImage: self::publicPathValue($heroSection?->imageUrl),
            heroImageAlt: self::firstNonEmpty([
                $heroContent->imageAlt,
                $event->title,
            ]),
            backLabel: $heroContent->backLabel,
            backHref: $heroContent->backHref,
            heroParagraphOne: $heroContent->paragraphOne,
            heroParagraphTwo: $heroContent->paragraphTwo,
            heroParagraphThree: $heroContent->paragraphThree,
            heroImageCaption: $heroContent->imageCaption,
            reserveLabel: $heroContent->reserveLabel,
            reserveHref: self::firstNonEmpty([$heroContent->reserveHref, $defaultCartHref]),
            leftInfoTitle: $infoPanelsContent->leftInfoTitle,
            leftInfoBody: $infoPanelsContent->leftInfoBody,
            leftInfoNote: $infoPanelsContent->leftInfoNote,
            rightInfoTitle: $infoPanelsContent->rightInfoTitle,
            rightInfoBody: $infoPanelsContent->rightInfoBody,
            highlightsTitle: $highlightsContent->highlightsTitle,
            highlightCards: self::buildHighlightCards($highlightsContent),
            mediaLeftTitle: $mediaScheduleContent->mediaLeftTitle,
            mediaLeftImage: self::publicPathValue($mediaScheduleContent->mediaLeftImage),
            mediaLeftImageAlt: $mediaScheduleContent->mediaLeftImageAlt,
            previewVideo: self::publicPathValue($mediaScheduleContent->previewVideo),
            previewTitle: $mediaScheduleContent->previewTitle,
            previewMeta: $mediaScheduleContent->previewMeta,
            previewTipPrimary: $mediaScheduleContent->previewTipPrimary,
            previewTipSecondary: $mediaScheduleContent->previewTipSecondary,
            mediaRightTitle: $mediaScheduleContent->mediaRightTitle,
            scheduleIntro: $mediaScheduleContent->scheduleIntro,
            scheduleNote: $mediaScheduleContent->scheduleNote,
            scheduleDayLabel: $mediaScheduleContent->scheduleDayLabel,
            scheduleTimeLabel: $mediaScheduleContent->scheduleTimeLabel,
            scheduleShowLabel: $mediaScheduleContent->scheduleShowLabel,
            scheduleLanguageLabel: $mediaScheduleContent->scheduleLanguageLabel,
            schedulePriceLabel: $mediaScheduleContent->schedulePriceLabel,
            scheduleActionLabel: $mediaScheduleContent->scheduleActionLabel,
            sessions: self::buildSessionViewModels($data->sessions, $data->prices, self::firstNonEmpty([$mediaScheduleContent->scheduleActionHref, $defaultCartHref]), $event->title),
            galleryTitle: self::stringValue($gallerySection?->title),
            galleryImages: self::buildGalleryImages($galleryContent, $event->title),
            page: $data->page,
            title: $event->title !== '' ? $event->title : 'Story Detail',
        );
    }

    // Maps the Story highlights payload into render-ready highlight cards.
    private static function buildHighlightCards(StoryDetailHighlightsContent $content): array
    {
        $source = [
            [$content->highlight1Title, $content->highlight1Body, $content->highlight1Image],
            [$content->highlight2Title, $content->highlight2Body, $content->highlight2Image],
            [$content->highlight3Title, $content->highlight3Body, $content->highlight3Image],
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

    // Maps the live Story sessions into the detail schedule rows.
    private static function buildSessionViewModels(array $sessions, array $prices, string $reserveHref, string $eventTitle): array
    {
        $priceText = self::formatPriceRange($prices);

        return array_map(
            static function (\App\Models\SessionWithLocation $session) use ($priceText, $eventTitle, $reserveHref): StorySessionViewModel {
                return new StorySessionViewModel(
                    day: self::formatSessionDay($session),
                    time: self::formatSessionTime($session),
                    language: self::stringValue($session->language),
                    location: self::firstNonEmpty([
                        $session->locationName,
                        trim($session->locationAddress . ' ' . $session->locationCity),
                    ]),
                    price: $priceText,
                    remarks: self::firstNonEmpty([
                        self::stringValue($session->remarks),
                        $eventTitle,
                    ]),
                    reserveHref: $session->availableSeats > 0 ? $reserveHref : '',
                );
            },
            $sessions
        );
    }

    // Maps the Story gallery payload into render-ready gallery images.
    private static function buildGalleryImages(StoryDetailGalleryContent $content, string $eventTitle): array
    {
        $source = [
            [$content->galleryImage1, $content->galleryImage1Alt],
            [$content->galleryImage2, $content->galleryImage2Alt],
            [$content->galleryImage3, $content->galleryImage3Alt],
        ];

        $galleryImages = [];
        foreach ($source as [$image, $altText]) {
            $path = self::publicPathValue($image);
            if ($path === '') {
                continue;
            }

            $galleryImages[] = new StoryGalleryImageViewModel(
                image: $path,
                altText: self::firstNonEmpty([$altText, $eventTitle]),
            );
        }

        return $galleryImages;
    }

    // Finds the first Story detail section for the requested shared section type.
    private static function findFirstSection(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $sectionType) {
                return $section;
            }
        }

        return null;
    }

    /** @return array<string, mixed> */
    // Decodes one stored Story detail section payload into an array.
    private static function decodePayload(?string $value): array
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);
        return is_array($decoded) ? $decoded : [];
    }

    /** @param TicketPrice[] $prices */
    // Formats the Story detail ticket prices into the shared public label.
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

    // Formats one Story session date into the public schedule day label.
    private static function formatSessionDay(\App\Models\SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);
        return $timestamp !== false ? date('D d M', $timestamp) : $session->sessionDate;
    }

    // Formats one Story session time range into the public schedule time label.
    private static function formatSessionTime(?\App\Models\SessionWithLocation $session): string
    {
        if ($session === null) {
            return '';
        }

        return substr($session->startTime, 0, 5) . ' - ' . substr($session->endTime, 0, 5);
    }

    // Builds the shared cart URL for one public Story event action.
    private static function eventCartHref(int $eventId): string
    {
        return $eventId > 0
            ? '/cart?event=' . urlencode((string) $eventId)
            : '/cart';
    }

    // Returns one explicit public Story image path when the stored value already points at a public asset.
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

    // Normalizes one Story detail payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    /** @param array<int, string> $values */
    // Returns the first non-empty Story detail value from one ordered list.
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
