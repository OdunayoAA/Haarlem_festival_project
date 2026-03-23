<?php

namespace App\ViewModels\Story;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Story\StoryLandingAboutContent;
use App\Models\Story\StoryLandingCardsContent;
use App\Models\Story\StoryLandingCardData;
use App\Models\Story\StoryLandingInfoContent;
use App\Models\Story\StoryLandingPageData;

final class StoryLandingPageViewModel
{
    /**
     * @param string[] $filters
     * @param StoryCardViewModel[] $cards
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
        public string $bottomCtaEyebrow,
        public string $bottomCtaTitle,
        public string $bottomCtaBody,
        public string $bottomCtaButtonLabel,
        public string $bottomCtaButtonHref,
        public array $filters,
        public array $cards,
        public string $title = 'Stories - Haarlem Festival',
        public string $css = '/css/story/homePage.css',
    ) {}

    // Maps the typed Story landing data into the render-ready landing page viewmodel.
    public static function fromData(StoryLandingPageData $data): self
    {
        $page = $data->page;
        $heroSection = self::findFirstSection($page, 'hero_banner');
        $aboutSection = self::findFirstSection($page, 'about_section');
        $infoSection = self::findFirstSection($page, 'story_info');
        $cardsSection = self::findFirstSection($page, 'story_cards');

        $heroContent = self::decodePayload($heroSection?->content);
        $aboutContent = StoryLandingAboutContent::fromPayload(self::decodePayload($aboutSection?->content));
        $infoContent = StoryLandingInfoContent::fromPayload(self::decodePayload($infoSection?->content));
        $cardsContent = StoryLandingCardsContent::fromPayload(self::decodePayload($cardsSection?->content));
        $cards = self::mapCards($data->cards);

        return new self(
            heroEyebrow: self::stringValue($heroContent['eyebrow'] ?? null),
            heroTitle: self::stringValue($heroSection?->title),
            heroSubline: self::stringValue($heroContent['subline'] ?? null),
            heroSubtitle: self::stringValue($heroContent['subtitle'] ?? null),
            heroImage: self::normalizeImagePath($heroSection?->imageUrl),
            heroImageAlt: self::firstNonEmpty([
                self::stringValue($heroContent['imageAlt'] ?? null),
                self::stringValue($heroSection?->title),
            ]),
            aboutChipLabel: self::stringValue($aboutSection?->labelText),
            aboutTitle: self::stringValue($aboutSection?->title),
            aboutBody: $aboutContent->body,
            aboutParagraphOne: $aboutContent->paragraphOne,
            aboutParagraphTwo: $aboutContent->paragraphTwo,
            aboutImage: self::normalizeImagePath($aboutSection?->imageUrl),
            aboutImageAlt: self::firstNonEmpty([
                $aboutContent->imageAlt,
                self::stringValue($aboutSection?->title),
            ]),
            aboutImageCardLabel: self::stringValue($aboutSection?->labelText),
            aboutImageCardTitle: self::stringValue($aboutSection?->subtitle),
            aboutButtonLabel: self::stringValue($aboutSection?->buttonText),
            aboutButtonHref: self::stringValue($aboutSection?->buttonUrl),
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
            infoButtonHref: self::stringValue($infoContent->buttonHref),
            cardsIntroTitle: self::stringValue($cardsSection?->title),
            cardsIntroBody: $cardsContent->introBody,
            filtersLabel: $cardsContent->filtersLabel,
            bottomCtaEyebrow: $cardsContent->bottomCtaEyebrow,
            bottomCtaTitle: $cardsContent->bottomCtaTitle,
            bottomCtaBody: $cardsContent->bottomCtaBody,
            bottomCtaButtonLabel: $cardsContent->bottomCtaButtonLabel,
            bottomCtaButtonHref: $cardsContent->bottomCtaButtonHref,
            filters: self::collectFilters($cards),
            cards: $cards,
            title: self::stringValue($page->title),
        );
    }

    // Maps the typed landing cards into render-ready card viewmodels.
    private static function mapCards(array $cards): array
    {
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
                actionLabel: $card->actionLabel,
                dayFilters: $card->dayFilters,
                languageFilters: $card->languageFilters,
                ageFilter: $card->ageFilter,
            ),
            $cards,
        );
    }

    // Collects the Story landing filter labels from the DB-driven Story card data.
    private static function collectFilters(array $cards): array
    {
        $languages = [];
        $days = [];
        $ages = [];

        foreach ($cards as $card) {
            foreach ($card->languageFilters as $language) {
                $languages[$language] = $language;
            }

            foreach ($card->dayFilters as $day) {
                $days[$day] = $day;
            }

            if ($card->ageFilter !== '') {
                $ages[$card->ageFilter] = $card->ageFilter;
            }
        }

        $orderedDays = [];
        foreach (['Thursday', 'Friday', 'Saturday', 'Sunday'] as $day) {
            if (isset($days[$day])) {
                $orderedDays[] = $day;
            }
        }

        $orderedAges = array_values($ages);
        usort($orderedAges, static function (string $left, string $right): int {
            return (int) filter_var($left, FILTER_SANITIZE_NUMBER_INT) <=> (int) filter_var($right, FILTER_SANITIZE_NUMBER_INT);
        });

        return [
            'All',
            ...array_values($languages),
            ...$orderedDays,
            ...array_map(static fn(string $age): string => 'Age ' . $age, $orderedAges),
        ];
    }

    // Finds the first visible page section for the requested Story landing section type.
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
    // Decodes one stored Story landing section payload into an array.
    private static function decodePayload(?string $value): array
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);
        return is_array($decoded) ? $decoded : [];
    }

    // Resolves one Story landing image path into the public URL used by the frontend.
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

    // Normalizes one Story landing payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    /** @param array<int, string> $values */
    // Returns the first non-empty Story landing value from one ordered list.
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
