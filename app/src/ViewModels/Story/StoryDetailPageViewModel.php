<?php

namespace App\ViewModels\Story;

use App\Models\Image;
use App\Models\PageSection;
use App\Models\Story\StoryDetailContent;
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
        public string $previewTitle,
        public string $previewMeta,
        public string $previewTipPrimary,
        public string $previewTipSecondary,
        public string $previewPlayLabel,
        public string $mediaRightTitle,
        public string $mediaRightImage,
        public string $mediaRightImageAlt,
        public string $scheduleIntro,
        public string $scheduleNote,
        public string $scheduleDayLabel,
        public string $scheduleTimeLabel,
        public string $scheduleShowLabel,
        public string $scheduleLanguageLabel,
        public string $scheduleLocationLabel,
        public string $schedulePriceLabel,
        public string $scheduleActionLabel,
        public array $sessions,
        public string $galleryTitle,
        public array $galleryImages,
        public string $title = 'Story Detail - Haarlem Festival',
        public string $css = '/css/story/detailPage.css',
    ) {}

    public static function fromData(StoryDetailPageData $data): self
    {
        $heroSection = self::findFirstSection($data->page->sections, 'hero');
        $aboutSection = self::findFirstSection($data->page->sections, 'about_us');
        $gallerySection = self::findFirstSection($data->page->sections, 'gallery');
        $heroContent = self::decodePayload($heroSection?->content);
        $detailContent = StoryDetailContent::fromPayload(self::decodePayload($aboutSection?->content));
        $galleryContent = self::decodePayload($gallerySection?->content);

        $event = $data->event;
        $resolvedHeroImage = self::firstNonEmpty([
            $heroSection?->imageUrl,
            $aboutSection?->imageUrl,
            $event->hero_image,
            self::findImageByType($data->images, 'detail_hero')?->fileName,
        ]);
        if ($resolvedHeroImage !== '') {
            $event->hero_image = self::normalizeImagePath($resolvedHeroImage);
        }

        return new self(
            event: $event,
            heroImageAlt: self::firstNonEmpty([
                self::stringValue($heroContent['imageAlt'] ?? null),
                $detailContent->imageAlt,
                self::stringValue($heroSection?->title),
                self::stringValue($aboutSection?->title),
                $event->title,
            ]),
            backLabel: self::firstNonEmpty([$detailContent->backLabel, 'Back']),
            backHref: self::firstNonEmpty([$detailContent->backHref, '/stories']),
            heroParagraphOne: self::firstNonEmpty([
                self::stringValue($heroContent['paragraphOne'] ?? null),
                self::stringValue($heroSection?->subtitle),
                $detailContent->paragraphOne,
                self::stringValue($heroSection?->content),
            ]),
            heroParagraphTwo: self::firstNonEmpty([
                self::stringValue($heroContent['paragraphTwo'] ?? null),
                $detailContent->paragraphTwo,
            ]),
            heroParagraphThree: self::firstNonEmpty([
                self::stringValue($heroContent['paragraphThree'] ?? null),
                $detailContent->paragraphThree,
                self::stringValue($aboutSection?->content),
            ]),
            heroImageCaption: self::firstNonEmpty([
                self::stringValue($heroContent['imageCaption'] ?? null),
                $detailContent->imageCaption,
            ]),
            reserveLabel: self::firstNonEmpty([
                self::stringValue($heroSection?->buttonText),
                $detailContent->reserveLabel,
                'Reserve',
            ]),
            reserveHref: self::firstNonEmpty([
                self::stringValue($heroSection?->buttonUrl),
                $detailContent->reserveHref,
                '/stories',
            ]),
            leftInfoTitle: $detailContent->leftInfoTitle,
            leftInfoBody: $detailContent->leftInfoBody,
            leftInfoNote: $detailContent->leftInfoNote,
            rightInfoTitle: $detailContent->rightInfoTitle,
            rightInfoBody: $detailContent->rightInfoBody,
            highlightsTitle: $detailContent->highlightsTitle,
            highlightCards: self::buildHighlightCards($detailContent),
            mediaLeftTitle: $detailContent->mediaLeftTitle,
            mediaLeftImage: self::normalizeImagePath($detailContent->mediaLeftImage),
            mediaLeftImageAlt: $detailContent->mediaLeftImageAlt,
            previewTitle: $detailContent->previewTitle,
            previewMeta: $detailContent->previewMeta,
            previewTipPrimary: $detailContent->previewTipPrimary,
            previewTipSecondary: $detailContent->previewTipSecondary,
            previewPlayLabel: self::firstNonEmpty([$detailContent->previewPlayLabel, 'Play preview']),
            mediaRightTitle: $detailContent->mediaRightTitle,
            mediaRightImage: self::normalizeImagePath($detailContent->mediaRightImage),
            mediaRightImageAlt: $detailContent->mediaRightImageAlt,
            scheduleIntro: $detailContent->scheduleIntro,
            scheduleNote: $detailContent->scheduleNote,
            scheduleDayLabel: self::firstNonEmpty([$detailContent->scheduleDayLabel, 'Day']),
            scheduleTimeLabel: self::firstNonEmpty([$detailContent->scheduleTimeLabel, 'Time']),
            scheduleShowLabel: self::firstNonEmpty([$detailContent->scheduleShowLabel, 'Show']),
            scheduleLanguageLabel: self::firstNonEmpty([$detailContent->scheduleLanguageLabel, 'Language']),
            scheduleLocationLabel: self::firstNonEmpty([$detailContent->scheduleLocationLabel, 'Location']),
            schedulePriceLabel: self::firstNonEmpty([$detailContent->schedulePriceLabel, 'Price']),
            scheduleActionLabel: self::firstNonEmpty([$detailContent->scheduleActionLabel, 'Reserve']),
            sessions: self::buildSessionViewModels($data->sessions, $data->prices, $event->title),
            galleryTitle: self::firstNonEmpty([
                self::stringValue($gallerySection?->title),
                self::stringValue($galleryContent['galleryTitle'] ?? null),
                $detailContent->galleryTitle,
            ]),
            galleryImages: self::buildGalleryImages($galleryContent !== [] ? $galleryContent : self::decodePayload($aboutSection?->content), $data->images),
            title: $event->title !== '' ? $event->title : 'Story Detail',
        );
    }

    private static function buildHighlightCards(StoryDetailContent $content): array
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
                image: self::normalizeImagePath($image),
                title: $title,
                body: $body,
            );
        }

        return $cards;
    }

    private static function buildSessionViewModels(array $sessions, array $prices, string $eventTitle): array
    {
        $priceText = self::formatPriceRange($prices);

        return array_map(
            static function (\App\Models\SessionWithLocation $session) use ($priceText, $eventTitle): StorySessionViewModel {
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
                );
            },
            $sessions
        );
    }

    private static function buildGalleryImages(array $payload, array $images): array
    {
        $galleryImages = [];
        for ($index = 1; $index <= 3; $index++) {
            $image = self::findImageByType($images, 'gallery_' . $index);
            $path = self::normalizeImagePath($payload['galleryImage' . $index] ?? $image?->fileName);
            $caption = self::stringValue($payload['galleryImage' . $index . 'Caption'] ?? null);
            $altText = self::firstNonEmpty([$image?->altText ?? '', $caption]);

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

    private static function findFirstSection(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $sectionType && ($section->isVisible ?? true)) {
                return $section;
            }
        }

        return null;
    }

    /** @return array<string, mixed> */
    private static function decodePayload(?string $value): array
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);
        return is_array($decoded) ? $decoded : [];
    }

    /** @param Image[] $images */
    private static function findImageByType(array $images, string $imageType): ?Image
    {
        foreach ($images as $image) {
            if ($image->imageType === $imageType) {
                return $image;
            }
        }

        return null;
    }

    /** @param TicketPrice[] $prices */
    private static function formatPriceRange(array $prices): string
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

    private static function formatSessionDay(\App\Models\SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);
        return $timestamp !== false ? date('D d M', $timestamp) : $session->sessionDate;
    }

    private static function formatSessionTime(?\App\Models\SessionWithLocation $session): string
    {
        if ($session === null) {
            return '';
        }

        return substr($session->startTime, 0, 5) . ' - ' . substr($session->endTime, 0, 5);
    }

    private static function normalizeImagePath(mixed $value): string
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

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    /** @param array<int, string> $values */
    private static function firstNonEmpty(array $values): string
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
