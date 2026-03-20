<?php

namespace App\ViewModels\Story;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Story\StoryLandingAboutContent;
use App\Models\Story\StoryLandingCardsContent;
use App\Models\Story\StoryLandingInfoContent;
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
        public string $aboutImageCardLabel,
        public string $aboutImageCardTitle,
        public string $aboutButtonLabel,
        public string $aboutButtonHref,
        public string $infoGalleryImage1,
        public string $infoGalleryImage1Alt,
        public string $infoGalleryImage2,
        public string $infoGalleryImage2Alt,
        public string $infoGalleryImage3,
        public string $infoGalleryImage3Alt,
        public string $infoGalleryImage4,
        public string $infoGalleryImage4Alt,
        public string $infoExpectTitle,
        public string $infoExpectBody,
        public string $infoBudgetTitle,
        public string $infoBudgetBody,
        public string $infoButtonLabel,
        public string $infoButtonHref,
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
        $infoSection = self::findFirstSection($page, 'story_info');
        $cardsSection = self::findFirstSection($page, 'story_cards');

        $heroContent = self::decodePayload($heroSection?->content);
        $aboutContent = StoryLandingAboutContent::fromPayload(self::decodePayload($aboutSection?->content));
        $infoContent = self::resolveInfoContent($infoSection, $aboutContent);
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
                'About',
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
            aboutImageCardLabel: self::stringValue($aboutSection?->labelText),
            aboutImageCardTitle: self::firstNonEmpty([
                self::stringValue($aboutSection?->subtitle),
                $aboutContent->mainImageCaption,
            ]),
            aboutButtonLabel: self::firstNonEmpty([
                self::stringValue($aboutSection?->buttonText),
                $aboutContent->primaryButtonLabel,
            ]),
            aboutButtonHref: self::normalizeLandingHref(self::firstNonEmpty([
                self::stringValue($aboutSection?->buttonUrl),
                $aboutContent->primaryButtonHref,
            ]), '/stories#story-highlights'),
            infoGalleryImage1: self::normalizeImagePath($infoContent->galleryImage1),
            infoGalleryImage1Alt: $infoContent->galleryImage1Alt,
            infoGalleryImage2: self::normalizeImagePath($infoContent->galleryImage2),
            infoGalleryImage2Alt: $infoContent->galleryImage2Alt,
            infoGalleryImage3: self::normalizeImagePath($infoContent->galleryImage3),
            infoGalleryImage3Alt: $infoContent->galleryImage3Alt,
            infoGalleryImage4: self::normalizeImagePath($infoContent->galleryImage4),
            infoGalleryImage4Alt: $infoContent->galleryImage4Alt,
            infoExpectTitle: $infoContent->expectTitle,
            infoExpectBody: $infoContent->expectBody,
            infoBudgetTitle: $infoContent->budgetTitle,
            infoBudgetBody: $infoContent->budgetBody,
            infoButtonLabel: $infoContent->buttonLabel,
            infoButtonHref: self::normalizeLandingHref($infoContent->buttonHref, '/stories/schedule'),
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

    // Resolves the new Story info section and falls back to the legacy about payload until the CMS data is split.
    private static function resolveInfoContent(?PageSection $infoSection, StoryLandingAboutContent $aboutContent): StoryLandingInfoContent
    {
        $payload = StoryLandingInfoContent::fromPayload(self::decodePayload($infoSection?->content));

        if (self::infoContentHasValues($payload)) {
            return $payload;
        }

        return StoryLandingInfoContent::fromLegacyAboutContent($aboutContent);
    }

    private static function infoContentHasValues(StoryLandingInfoContent $content): bool
    {
        return self::firstNonEmpty([
            $content->expectTitle,
            $content->expectBody,
            $content->budgetTitle,
            $content->budgetBody,
            $content->buttonLabel,
            $content->buttonHref,
            $content->galleryImage1,
            $content->galleryImage2,
            $content->galleryImage3,
            $content->galleryImage4,
        ]) !== '';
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
