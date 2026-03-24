<?php

namespace App\ViewModels\Homepage;

use App\Models\Homepage\HomepageAboutContent;
use App\Models\Homepage\HomepageHeroContent;
use App\Models\Homepage\HomepagePageData;
use App\Models\PageSection;

final class HomepageViewModel
{
    /**
     * @param PromoSectionViewModel[] $experienceCards
     * @param string[] $locationFilters
     * @param string[] $locationNames
     */
    public function __construct(
        public HeroSectionViewModel $hero,
        public StatsSectionViewModel $stats,
        public AboutSectionViewModel $about,
        public array $experienceCards,
        public PromoSectionViewModel $history,
        public PromoSectionViewModel $stories,
        public PromoSectionViewModel $jazz,
        public PromoSectionViewModel $dance,
        public PromoSectionViewModel $yummy,
        public string $experienceEyebrow,
        public array $locationFilters,
        public array $locationNames,
        public string $locationsTitle,
        public string $locationsSubtitle,
        public string $locationsFilterHeading,
        public string $locationsFilterHelp,
        public string $title = 'Haarlem Festival',
        public string $css = '/css/homepage/index.css',
    ) {}

    // Maps the typed homepage data into the render-ready homepage viewmodel.
    public static function fromData(HomepagePageData $data): self
    {
        $page = $data->page;
        $heroSection = self::findFirstSection($page->sections, 'hero_banner');
        $aboutSection = self::findFirstSection($page->sections, 'about_section');
        $heroContent = HomepageHeroContent::fromPayload(self::decodePayload($heroSection?->content));
        $aboutContent = HomepageAboutContent::fromPayload(self::decodePayload($aboutSection?->content));

        $cardsByType = [];
        foreach ($data->cards as $card) {
            $cardsByType[$card->sectionType] = new PromoSectionViewModel(
                kicker: self::labelFromSectionType($card->sectionType),
                title: $card->title,
                body: $card->body,
                buttonLabel: $card->buttonLabel,
                buttonHref: $card->buttonHref,
                imagePath: self::normalizeImagePath($card->imagePath),
                imageAlt: $card->imageAlt,
            );
        }

        $experienceCards = [];
        foreach (['history_card', 'stories_card', 'jazz_card', 'dance_card'] as $sectionType) {
            if (isset($cardsByType[$sectionType])) {
                $experienceCards[] = $cardsByType[$sectionType];
            }
        }

        $locationFilters = array_values(array_filter([
            $aboutContent->locationsAllLabel,
            $cardsByType['yummy_card']->title ?? '',
            $cardsByType['jazz_card']->title ?? '',
            $cardsByType['stories_card']->title ?? '',
            $cardsByType['history_card']->title ?? '',
            $cardsByType['dance_card']->title ?? '',
        ], static fn(string $value): bool => $value !== ''));

        return new self(
            hero: new HeroSectionViewModel(
                kicker: $heroContent->kicker,
                title: self::stringValue($heroSection?->title),
                subtitle: self::firstNonEmpty([
                    $heroContent->subline,
                    $heroContent->subtitle,
                    self::stringValue($heroSection?->subtitle),
                ]),
                imagePath: self::normalizeImagePath($heroSection?->imageUrl),
                imageAlt: self::firstNonEmpty([
                    $heroContent->imageAlt,
                    self::stringValue($heroSection?->title),
                ]),
            ),
            stats: new StatsSectionViewModel(
                days: $data->dayCount,
                eventCount: $data->eventTypeCount,
                venueCountLabel: (string) $data->venueCount,
                venueCountSubLabel: $aboutContent->statsVenuesLabel,
                imageLeftPath: self::normalizeImagePath($cardsByType['history_card']->imagePath ?? $cardsByType['stories_card']->imagePath ?? ''),
                imageLeftAlt: $cardsByType['history_card']->imageAlt ?? '',
                imageRightPath: self::normalizeImagePath($cardsByType['jazz_card']->imagePath ?? $cardsByType['dance_card']->imagePath ?? ''),
                imageRightAlt: $cardsByType['jazz_card']->imageAlt ?? '',
                daysLabel: $aboutContent->statsDaysLabel,
                eventsLabel: $aboutContent->statsEventsLabel,
                venuesLabel: $aboutContent->statsVenuesLabel,
            ),
            about: new AboutSectionViewModel(
                kicker: self::stringValue($aboutSection?->labelText),
                title: self::stringValue($aboutSection?->title),
                bodyHtml: $aboutContent->body,
                featureTitle: $aboutContent->featureTitle,
                featureBodyHtml: $aboutContent->featureBody,
                featureButtonLabel: $aboutContent->featureButtonLabel,
                featureButtonHref: $aboutContent->featureButtonHref,
            ),
            experienceCards: $experienceCards,
            history: $cardsByType['history_card'] ?? self::emptyPromo(),
            stories: $cardsByType['stories_card'] ?? self::emptyPromo(),
            jazz: $cardsByType['jazz_card'] ?? self::emptyPromo(),
            dance: $cardsByType['dance_card'] ?? self::emptyPromo(),
            yummy: $cardsByType['yummy_card'] ?? self::emptyPromo(),
            experienceEyebrow: $aboutContent->experienceEyebrow,
            locationFilters: $locationFilters,
            locationNames: array_map(
                static fn(\App\Models\Location $location): string => $location->name,
                array_slice($data->locations, 0, 8)
            ),
            locationsTitle: $aboutContent->locationsTitle,
            locationsSubtitle: $aboutContent->locationsSubtitle,
            locationsFilterHeading: $aboutContent->locationsFilterHeading,
            locationsFilterHelp: $aboutContent->locationsFilterHelp,
            title: self::stringValue($page->title),
        );
    }

    // Builds one empty homepage promo card when a homepage card row is missing.
    private static function emptyPromo(): PromoSectionViewModel
    {
        return new PromoSectionViewModel('', '', '', '', '', '', '');
    }

    // Maps one homepage card section type into the public card kicker shown in the UI.
    private static function labelFromSectionType(string $sectionType): string
    {
        return match ($sectionType) {
            'history_card' => 'History',
            'stories_card' => 'Stories',
            'jazz_card' => 'Jazz',
            'dance_card' => 'Dance',
            'yummy_card' => 'Yummy',
            default => '',
        };
    }

    // Finds the first visible homepage section for the requested section type.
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
    // Decodes one stored homepage section payload into an array.
    private static function decodePayload(?string $value): array
    {
        $trimmed = trim((string) $value);

        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : [];
    }

    // Resolves one homepage image path into the public URL used by the frontend.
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

    // Normalizes one homepage payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    /** @param array<int, string> $values */
    // Returns the first non-empty homepage value from one ordered list.
    private static function firstNonEmpty(array $values): string
    {
        foreach ($values as $value) {
            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }
}
