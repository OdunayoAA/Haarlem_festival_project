<?php

namespace App\ViewModels\Homepage;

use App\Models\Homepage\HomepageHeroContent;
use App\Models\Homepage\HomepageTextSectionContent;
use App\Models\Page;
use App\Models\PageSection;

final class HomepageViewModel
{
    /**
     * @param PromoSectionViewModel[] $cards
     */
    public function __construct(
        public HeroSectionViewModel $hero,
        public AboutSectionViewModel $about,
        public array $cards,
        public string $title = 'Haarlem Festival',
        public string $css = '/css/homepage/index.css',
    ) {}

    public static function fromPage(Page $page): self
    {
        $heroSection = self::findFirstSection($page->sections, 'hero_banner');
        $aboutSection = self::findFirstSection($page->sections, 'about_section');
        $heroContent = HomepageHeroContent::fromPayload(self::decodePayload($heroSection?->content));
        $aboutContent = HomepageTextSectionContent::fromPayload(
            self::decodePayload($aboutSection?->content),
            self::stringValue($aboutSection?->title)
        );

        return new self(
            hero: new HeroSectionViewModel(
                kicker: $heroContent->kicker,
                title: self::stringValue($heroSection?->title),
                subtitle: self::firstNonEmpty([
                    $heroContent->subtitle,
                    self::stringValue($heroSection?->content),
                ]),
                imagePath: self::normalizeImagePath($heroSection?->imageUrl),
                imageAlt: self::firstNonEmpty([
                    $heroContent->imageAlt,
                    self::stringValue($heroSection?->title),
                ]),
            ),
            about: new AboutSectionViewModel(
                kicker: self::firstNonEmpty([
                    self::stringValue($aboutSection?->labelText),
                    $aboutContent->kicker,
                    'About',
                ]),
                title: self::stringValue($aboutSection?->title),
                bodyHtml: self::firstNonEmpty([
                    $aboutContent->body,
                    self::stringValue($aboutSection?->content),
                ]),
            ),
            cards: self::buildCards($page),
            title: self::firstNonEmpty([
                self::stringValue($page->title),
                'Haarlem Festival',
            ]),
        );
    }

    /**
     * @return PromoSectionViewModel[]
     */
    private static function buildCards(Page $page): array
    {
        $cardMap = [
            'jazz_card' => '/jazz',
            'yummy_card' => '/yummy',
            'dance_card' => '/dance',
            'stories_card' => '/stories',
            'history_card' => '/history',
        ];

        $cards = [];

        foreach ($cardMap as $sectionType => $defaultHref) {
            $section = self::findFirstSection($page->sections, $sectionType);

            if ($section === null) {
                continue;
            }

            $content = HomepageTextSectionContent::fromPayload(
                self::decodePayload($section->content),
                self::stringValue($section->title)
            );

            $cards[] = new PromoSectionViewModel(
                kicker: $content->kicker,
                title: self::firstNonEmpty([
                    $content->title,
                    self::stringValue($section->title),
                ]),
                body: self::firstNonEmpty([
                    $content->body,
                    self::stringValue($section->content),
                ]),
                buttonLabel: self::firstNonEmpty([
                    $content->buttonLabel,
                    self::stringValue($section->buttonText),
                    'Explore',
                ]),
                buttonHref: self::firstNonEmpty([
                    $content->buttonHref,
                    self::stringValue($section->buttonUrl),
                    $defaultHref,
                ]),
                imagePath: self::normalizeImagePath($section->imageUrl),
                imageAlt: self::firstNonEmpty([
                    $content->imageAlt,
                    self::stringValue($section->title),
                ]),
            );
        }

        return $cards;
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
            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }
}
