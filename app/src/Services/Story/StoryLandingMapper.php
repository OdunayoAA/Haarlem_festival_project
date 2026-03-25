<?php

namespace App\Services\Story;

use App\Models\Page;
use App\Models\Story\StoryEventAggregate;
use App\Models\Story\StoryLandingCardData;
use App\Models\Story\StoryLandingPageData;

final class StoryLandingMapper
{
    public function __construct(private ?StoryFormatter $storyFormatter = null)
    {
        $this->storyFormatter = $storyFormatter ?? new StoryFormatter();
    }

    // Builds the typed Story landing page data using StoryLandingCardData records mapped by this mapper.
    public function mapPageData(Page $page, array $aggregates): StoryLandingPageData
    {
        return new StoryLandingPageData(
            page: $page,
            cards: $this->mapLandingCards($aggregates),
        );
    }

    // Maps shared Story event aggregates into the landing cards shown on the public Story landing page.
    public function mapLandingCards(array $aggregates): array
    {
        $cards = [];

        foreach ($aggregates as $aggregate) {
            $card = $this->mapLandingCard($aggregate);

            if ($card !== null) {
                $cards[] = $card;
            }
        }

        return $cards;
    }

    // Maps one shared Story event aggregate into one public Story landing card.
    private function mapLandingCard(StoryEventAggregate $aggregate): ?StoryLandingCardData
    {
        if ($aggregate->event->id === null || $aggregate->page?->slug === null || $aggregate->page->slug === '') {
            return null;
        }

        $firstSession = $aggregate->sessions[0] ?? null;

        return new StoryLandingCardData(
            eventId: $aggregate->event->id,
            title: $this->storyFormatter->stringValue($aggregate->event->title),
            href: '/stories/' . $aggregate->page->slug,
            meta: $this->storyFormatter->stringValue($aggregate->event->description),
            time: $this->storyFormatter->formatSessionTime($firstSession),
            location: $firstSession?->locationName ?? '',
            price: $this->storyFormatter->formatPriceRange($aggregate->prices),
            image: $this->resolveLandingImage($aggregate),
            imageAlt: $this->storyFormatter->firstNonEmpty([
                $this->storyFormatter->stringValue($aggregate->event->title),
            ]),
            dayFilters: $this->resolveLandingDayFilters($aggregate->sessions),
            languageFilters: $this->resolveLandingLanguageFilters($aggregate->sessions),
            ageFilter: $this->resolveLandingAgeFilterForGroup($aggregate->sessions),
        );
    }

    // Resolves the Story landing image from the shared Story event record.
    private function resolveLandingImage(StoryEventAggregate $aggregate): string
    {
        return $this->publicPathValue($aggregate->event->hero_image);
    }

    // Resolves the Story landing day filters from the live shared session data.
    private function resolveLandingDayFilters(array $sessions): array
    {
        $labels = [];

        foreach ($sessions as $session) {
            $day = $this->storyFormatter->formatDayLabel($session);
            if ($day !== '' && !in_array($day, $labels, true)) {
                $labels[] = $day;
            }
        }

        return $labels;
    }

    // Resolves the Story landing language filters from the live shared session data.
    private function resolveLandingLanguageFilters(array $sessions): array
    {
        $labels = [];

        foreach ($sessions as $session) {
            $language = $this->storyFormatter->resolveLanguageLabel($session);
            if ($language !== '' && !in_array($language, $labels, true)) {
                $labels[] = $language;
            }
        }

        return $labels;
    }

    // Resolves the Story landing age filter shared by one grouped Story card.
    private function resolveLandingAgeFilterForGroup(array $sessions): string
    {
        foreach ($sessions as $session) {
            $age = $this->storyFormatter->resolveLandingAgeFilter($session);
            if ($age !== '') {
                return $age;
            }
        }

        return '';
    }

    // Returns one explicit public Story image path when the stored value already points at a public asset.
    private function publicPathValue(mixed $value): string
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
}
