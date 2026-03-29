<?php

namespace App\Mappers\Page;

use App\Models\SessionWithLocation;
use App\Models\Page\StoryEventAggregate;
use App\Models\Page\StoryScheduleDayGroup;
use App\Models\Page\StoryScheduleEntry;

final class PageStoryScheduleSectionMapper
{
    public function __construct(private ?PageStoryPresentationMapper $presentationMapper = null)
    {
        $this->presentationMapper = $presentationMapper ?? new PageStoryPresentationMapper();
    }

    // This builds the typed Story schedule day groups used by the shared story schedule page.
    public function buildScheduleGroups(array $aggregates): array
    {
        $groupEntries = [];
        $groupOrder = [];

        foreach ($aggregates as $aggregate) {
            if ($aggregate->page?->slug === null || $aggregate->page->slug === '' || $aggregate->sessions === []) {
                continue;
            }

            foreach ($aggregate->sessions as $session) {
                $dayKey = $this->presentationMapper->dayKey($session);
                $groupOrder[$dayKey] = $groupOrder[$dayKey] ?? $session->sessionDate;
                $groupEntries[$dayKey]['label'] = $this->presentationMapper->dayLabel($session);
                $groupEntries[$dayKey]['entries'][] = $this->mapEntry($aggregate, $session, $dayKey);
            }
        }

        return $this->sortedGroups($groupEntries, $groupOrder);
    }

    // This maps one Story aggregate and session into one typed schedule entry.
    private function mapEntry(StoryEventAggregate $aggregate, SessionWithLocation $session, string $dayKey): StoryScheduleEntry
    {
        return new StoryScheduleEntry(
            dayKey: $dayKey,
            dayLabel: $this->presentationMapper->dayLabel($session),
            dayShortLabel: $this->presentationMapper->dayShortLabel($session),
            eventTitle: trim((string) $aggregate->event->title),
            eventSummary: trim((string) $aggregate->event->description),
            timeLabel: $this->presentationMapper->formatSessionTime($session),
            venueName: $session->locationName,
            venueAddress: $this->presentationMapper->venueAddress($session),
            ageLabel: $this->presentationMapper->ageLabel($aggregate->sessions),
            languageLabel: strtoupper(trim((string) $session->language)),
            priceLabel: $this->presentationMapper->formatPriceRange($aggregate->prices),
            detailHref: '/stories/' . $aggregate->page->slug,
            detailLabel: 'View details',
            imagePath: $this->presentationMapper->scheduleImagePath($aggregate->images, $aggregate->event->hero_image),
            imageAlt: trim((string) $aggregate->event->title),
        );
    }

    // This builds and sorts the final Story schedule groups from the grouped entry buckets.
    private function sortedGroups(array $groupEntries, array $groupOrder): array
    {
        $groups = [];

        foreach ($groupEntries as $dayKey => $group) {
            $entries = $group['entries'] ?? [];
            usort($entries, fn(StoryScheduleEntry $left, StoryScheduleEntry $right): int => $this->presentationMapper->compareEntries($left, $right));
            $groups[] = new StoryScheduleDayGroup(
                dayKey: (string) $dayKey,
                dayLabel: trim((string) ($group['label'] ?? '')),
                anchorId: 'story-schedule-' . (string) $dayKey,
                entries: $entries,
            );
        }

        usort(
            $groups,
            fn(StoryScheduleDayGroup $left, StoryScheduleDayGroup $right): int => strcmp($groupOrder[$left->dayKey] ?? '', $groupOrder[$right->dayKey] ?? '')
        );

        return $groups;
    }
}
