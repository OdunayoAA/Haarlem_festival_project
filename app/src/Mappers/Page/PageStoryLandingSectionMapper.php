<?php

namespace App\Mappers\Page;

use App\Models\Page\StoryEventAggregate;
use App\Models\Page\StoryLandingCardData;

final class PageStoryLandingSectionMapper
{
    public function __construct(private ?PageStoryPresentationMapper $presentationMapper = null)
    {
        $this->presentationMapper = $presentationMapper ?? new PageStoryPresentationMapper();
    }

    // This maps the Story aggregates into the typed landing cards used by the shared story cards section.
    public function buildLandingCards(array $aggregates): array
    {
        return array_values(array_filter(array_map(fn(StoryEventAggregate $aggregate) => $this->mapCard($aggregate), $aggregates)));
    }

    // This maps one Story aggregate into one typed landing card model.
    private function mapCard(StoryEventAggregate $aggregate): ?StoryLandingCardData
    {
        if ($aggregate->page?->slug === null || trim($aggregate->page->slug) === '') {
            return null;
        }

        $firstSession = $aggregate->sessions[0] ?? null;

        return new StoryLandingCardData(
            eventId: (int) $aggregate->event->id,
            title: trim((string) $aggregate->event->title),
            href: '/stories/' . $aggregate->page->slug,
            meta: trim((string) $aggregate->event->description),
            time: $this->presentationMapper->formatSessionTime($firstSession),
            location: $firstSession?->locationName ?? '',
            price: $this->presentationMapper->formatPriceRange($aggregate->prices),
            image: $this->presentationMapper->scheduleImagePath($aggregate->images, $aggregate->event->hero_image),
            imageAlt: trim((string) $aggregate->event->title),
            dayFilters: $this->presentationMapper->landingDayFilters($aggregate->sessions),
            languageFilters: $this->presentationMapper->landingLanguageFilters($aggregate->sessions),
            ageFilter: $this->presentationMapper->landingAgeFilter($aggregate->sessions),
        );
    }
}
