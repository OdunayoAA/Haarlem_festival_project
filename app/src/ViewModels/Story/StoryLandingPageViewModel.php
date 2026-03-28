<?php

namespace App\ViewModels\Story;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Story\StoryLandingAboutContent;
use App\Models\Story\StoryLandingCardData;
use App\Models\Story\StoryLandingCardsContent;
use App\Models\Story\StoryLandingHeroContent;
use App\Models\Story\StoryLandingInfoContent;
use App\Models\Story\StoryLandingPageData;

final class StoryLandingPageViewModel
{
    /**
     * @param StoryFilterViewModel[] $filters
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
        public string $cardTimeLabel,
        public string $cardLocationLabel,
        public string $bottomCtaEyebrow,
        public string $bottomCtaTitle,
        public string $bottomCtaBody,
        public string $bottomCtaButtonLabel,
        public string $bottomCtaButtonHref,
        public array $filters,
        public array $cards,
        public Page $page,
        public string $css = '/css/story/homePage.css',
        public string $mainClass = 'story',
        public string $viewFolder = 'story',
        public string $title = 'Stories - Haarlem Festival',
    ) {}

    // Maps the typed Story landing data into the render-ready landing page viewmodel.
    public static function fromData(StoryLandingPageData $data): self
    {
        $page = $data->page;
        $heroSection = self::findFirstSection($page, 'hero_banner');
        $aboutSection = self::findFirstSection($page, 'about_section');
        $infoSection = self::findFirstSection($page, 'story_info');
        $cardsSection = self::findFirstSection($page, 'story_cards');

        $heroContent = StoryLandingHeroContent::fromPayload(self::decodePayload($heroSection?->content));
        $aboutContent = StoryLandingAboutContent::fromPayload(self::decodePayload($aboutSection?->content));
        $infoContent = StoryLandingInfoContent::fromPayload(self::decodePayload($infoSection?->content));
        $cardsContent = StoryLandingCardsContent::fromPayload(self::decodePayload($cardsSection?->content));
        $cards = self::mapCards($data->cards, $cardsContent->cardActionLabel);

        return new self(
            page: $page,
            heroEyebrow: $heroContent->eyebrow,
            heroTitle: self::stringValue($heroSection?->title),
            heroSubline: $heroContent->subline,
            heroSubtitle: $heroContent->subtitle,
            heroImage: self::publicPathValue($heroSection?->imageUrl),
            heroImageAlt: self::firstNonEmpty([
                $heroContent->imageAlt,
                self::stringValue($heroSection?->title),
            ]),
            aboutChipLabel: self::stringValue($aboutSection?->labelText),
            aboutTitle: self::stringValue($aboutSection?->title),
            aboutBody: $aboutContent->body,
            aboutImage: self::publicPathValue($aboutSection?->imageUrl),
            aboutImageAlt: self::firstNonEmpty([
                $aboutContent->imageAlt,
                self::stringValue($aboutSection?->title),
            ]),
            aboutImageCardLabel: $aboutContent->imageCardLabel,
            aboutImageCardTitle: self::stringValue($aboutSection?->subtitle),
            aboutButtonLabel: self::stringValue($aboutSection?->buttonText),
            aboutButtonHref: self::stringValue($aboutSection?->buttonUrl),
            infoGalleryImage1: self::publicPathValue($infoContent->galleryImage1),
            infoGalleryImage1Alt: $infoContent->galleryImage1Alt,
            infoGalleryImage2: self::publicPathValue($infoContent->galleryImage2),
            infoGalleryImage2Alt: $infoContent->galleryImage2Alt,
            infoGalleryImage3: self::publicPathValue($infoContent->galleryImage3),
            infoGalleryImage3Alt: $infoContent->galleryImage3Alt,
            infoGalleryImage4: self::publicPathValue($infoContent->galleryImage4),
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
            cardTimeLabel: $cardsContent->timeLabel,
            cardLocationLabel: $cardsContent->locationLabel,
            bottomCtaEyebrow: $cardsContent->bottomCtaEyebrow,
            bottomCtaTitle: $cardsContent->bottomCtaTitle,
            bottomCtaBody: $cardsContent->bottomCtaBody,
            bottomCtaButtonLabel: $cardsContent->bottomCtaButtonLabel,
            bottomCtaButtonHref: $cardsContent->bottomCtaButtonHref,
            filters: self::collectFilters($cards, $cardsContent->allFilterLabel),
            cards: $cards,
            title: self::stringValue($page->title),
        );
    }

    // Maps the typed landing cards into render-ready card viewmodels.
    private static function mapCards(array $cards, string $actionLabel): array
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
                actionLabel: $actionLabel,
                dayFilters: $card->dayFilters,
                languageFilters: $card->languageFilters,
                ageFilter: $card->ageFilter,
            ),
            $cards,
        );
    }

    // Collects the Story landing filter labels from the DB-driven Story card data.
    private static function collectFilters(array $cards, string $allFilterLabel): array
    {
        $filters = [];

        self::appendUniqueFilter($filters, 'all', $allFilterLabel);

        foreach ($cards as $card) {
            foreach ($card->languageFilters as $language) {
                self::appendUniqueFilter($filters, strtolower($language), $language);
            }
        }

        foreach ($cards as $card) {
            foreach ($card->dayFilters as $day) {
                self::appendUniqueFilter($filters, strtolower($day), $day);
            }
        }

        $ages = [];
        foreach ($cards as $card) {
            if ($card->ageFilter !== '') {
                $ages[$card->ageFilter] = $card->ageFilter;
            }
        }

        $orderedAges = array_values($ages);
        usort($orderedAges, static function (string $left, string $right): int {
            return (int) filter_var($left, FILTER_SANITIZE_NUMBER_INT) <=> (int) filter_var($right, FILTER_SANITIZE_NUMBER_INT);
        });

        foreach ($orderedAges as $age) {
            self::appendUniqueFilter($filters, strtolower($age), $age);
        }

        return $filters;
    }

    // Adds one Story landing filter once while preserving the public display order.
    private static function appendUniqueFilter(array &$filters, string $key, string $label): void
    {
        $normalizedKey = trim($key);
        $normalizedLabel = trim($label);

        if ($normalizedKey === '' || $normalizedLabel === '') {
            return;
        }

        foreach ($filters as $filter) {
            if ($filter->key === $normalizedKey) {
                return;
            }
        }

        $filters[] = new StoryFilterViewModel(
            key: $normalizedKey,
            label: $normalizedLabel,
        );
    }

    // Finds the first page section for the requested Story landing section type.
    private static function findFirstSection(Page $page, string $sectionType): ?PageSection
    {
        foreach ($page->sections as $section) {
            if ($section->sectionType === $sectionType) {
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

