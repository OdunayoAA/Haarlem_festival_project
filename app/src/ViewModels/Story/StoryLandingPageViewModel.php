<?php

namespace App\ViewModels\Story;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Story\StoryLandingAboutContent;
use App\Models\Story\StoryLandingCardsContent;
use App\Models\Story\StoryLandingPageData;

final class StoryLandingPageViewModel
{
    /**
     * @param StoryCardViewModel[] $cards
     * @param string[] $filters
     */
    public function __construct(
        public string $heroEyebrow,
        public string $heroTitle,
        public string $heroSubline,
        public string $heroSubtitle,
        public string $heroImage,
        public string $heroImageAlt,
        public string $aboutChipLabel,
        public string $aboutTitle,
        public string $aboutBody,
        public string $aboutParagraphOne,
        public string $aboutParagraphTwo,
        public string $aboutImage,
        public string $aboutImageAlt,
        public string $aboutMainImageCaption,
        public string $aboutButtonLabel,
        public string $aboutButtonHref,
        public string $aboutSecondaryButtonLabel,
        public string $aboutSecondaryButtonHref,
        public string $aboutGalleryImage1,
        public string $aboutGalleryImage1Alt,
        public string $aboutGalleryImage2,
        public string $aboutGalleryImage2Alt,
        public string $aboutGalleryImage3,
        public string $aboutGalleryImage3Alt,
        public string $aboutGalleryImage4,
        public string $aboutGalleryImage4Alt,
        public string $aboutExpectTitle,
        public string $aboutExpectBody,
        public string $aboutBudgetTitle,
        public string $aboutBudgetBody,
        public string $cardsIntroTitle,
        public string $cardsIntroBody,
        public string $filtersLabel,
        public array $filters,
        public string $promoTitle,
        public string $promoBody,
        public string $promoButtonLabel,
        public string $promoButtonHref,
        public array $cards,
        public string $title = 'Stories - Haarlem Festival',
        public string $css = '/css/story/homePage.css',
    ) {}

    public static function fromData(StoryLandingPageData $data): self
    {
        $page = $data->page;
        $heroSection = self::findFirstSection($page, 'hero_banner');
        $aboutSection = self::findFirstSection($page, 'about_section');
        $cardsSection = self::findFirstSection($page, 'story_cards');

        $heroContent = self::decodePayload($heroSection?->content);
        $aboutContent = StoryLandingAboutContent::fromPayload(self::decodePayload($aboutSection?->content));
        $cardsContent = StoryLandingCardsContent::fromPayload(self::decodePayload($cardsSection?->content));

        return new self(
            heroEyebrow: self::stringValue($heroContent['eyebrow'] ?? null),
            heroTitle: self::stringValue($heroSection?->title),
            heroSubline: self::stringValue($heroContent['subline'] ?? null),
            heroSubtitle: self::firstNonEmpty([
                self::stringValue($heroContent['subtitle'] ?? null),
                self::stringValue($heroSection?->content),
            ]),
            heroImage: self::normalizeImagePath($heroSection?->imageUrl),
            heroImageAlt: self::firstNonEmpty([
                self::stringValue($heroContent['imageAlt'] ?? null),
                self::stringValue($heroSection?->title),
            ]),
            aboutChipLabel: self::firstNonEmpty([
                $aboutContent->chipLabel,
                self::stringValue($aboutSection?->labelText),
            ]),
            aboutTitle: self::stringValue($aboutSection?->title),
            aboutBody: self::firstNonEmpty([
                $aboutContent->body,
                self::stringValue($aboutSection?->content),
            ]),
            aboutParagraphOne: $aboutContent->paragraphOne,
            aboutParagraphTwo: $aboutContent->paragraphTwo,
            aboutImage: self::normalizeImagePath($aboutSection?->imageUrl),
            aboutImageAlt: self::firstNonEmpty([
                $aboutContent->imageAlt,
                self::stringValue($aboutSection?->title),
            ]),
            aboutMainImageCaption: $aboutContent->mainImageCaption,
            aboutButtonLabel: self::firstNonEmpty([
                $aboutContent->primaryButtonLabel,
                self::stringValue($aboutSection?->buttonText),
            ]),
            aboutButtonHref: self::resolveLandingHighlightsHref($aboutContent),
            aboutSecondaryButtonLabel: $aboutContent->secondaryButtonLabel,
            aboutSecondaryButtonHref: self::resolveLandingScheduleHref($aboutContent),
            aboutGalleryImage1: self::normalizeImagePath($aboutContent->galleryImage1),
            aboutGalleryImage1Alt: $aboutContent->galleryImage1Alt,
            aboutGalleryImage2: self::normalizeImagePath($aboutContent->galleryImage2),
            aboutGalleryImage2Alt: $aboutContent->galleryImage2Alt,
            aboutGalleryImage3: self::normalizeImagePath($aboutContent->galleryImage3),
            aboutGalleryImage3Alt: $aboutContent->galleryImage3Alt,
            aboutGalleryImage4: self::normalizeImagePath($aboutContent->galleryImage4),
            aboutGalleryImage4Alt: $aboutContent->galleryImage4Alt,
            aboutExpectTitle: $aboutContent->expectTitle,
            aboutExpectBody: $aboutContent->expectBody,
            aboutBudgetTitle: $aboutContent->budgetTitle,
            aboutBudgetBody: $aboutContent->budgetBody,
            cardsIntroTitle: self::stringValue($cardsSection?->title),
            cardsIntroBody: $cardsContent->introBody,
            filtersLabel: $cardsContent->filtersLabel,
            filters: $cardsContent->filters,
            promoTitle: $cardsContent->promoTitle,
            promoBody: $cardsContent->promoBody,
            promoButtonLabel: $cardsContent->promoButtonLabel,
            promoButtonHref: self::normalizeLandingHref($cardsContent->promoButtonHref, '/stories/schedule'),
            cards: array_map(
                static fn(\App\Models\Story\StoryLandingCardData $card): StoryCardViewModel => new StoryCardViewModel(
                    eventId: $card->eventId,
                    title: $card->title,
                    href: $card->href,
                    meta: $card->meta,
                    time: $card->time,
                    location: $card->location,
                    price: $card->price,
                    image: $card->image,
                    imageAlt: $card->imageAlt,
                    actionLabel: $card->actionLabel,
                ),
                $data->cards
            ),
            title: self::stringValue($page->title) !== '' ? self::stringValue($page->title) : 'Stories',
        );
    }

    private static function findFirstSection(Page $page, string $sectionType): ?PageSection
    {
        foreach ($page->sections as $section) {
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

    private static function resolveLandingHighlightsHref(StoryLandingAboutContent $aboutContent): string
    {
        $href = self::normalizeLandingHref($aboutContent->primaryButtonHref, '#story-highlights');

        return str_starts_with($href, '#') ? $href : '#story-highlights';
    }

    private static function resolveLandingScheduleHref(StoryLandingAboutContent $aboutContent): string
    {
        return self::normalizeLandingHref($aboutContent->secondaryButtonHref, '/stories/schedule');
    }

    private static function normalizeLandingHref(string $href, string $fallback): string
    {
        $value = trim($href);

        if ($value === '' || str_starts_with($value, '/events/stories')) {
            return $fallback;
        }

        return $value;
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
