<?php

namespace App\Services\Story;

use App\Models\Page;
use App\Models\Story\StoryEventAggregate;
use App\Models\Story\StoryScheduleDayGroup;
use App\Models\Story\StoryScheduleEntry;
use App\Models\Story\StorySchedulePageData;
use App\Models\SessionWithLocation;

final class StoryScheduleMapper
{
    public function __construct(private ?StoryFormatter $storyFormatter = null)
    {
        $this->storyFormatter = $storyFormatter ?? new StoryFormatter();
    }

    // Builds the typed Story schedule page data using StoryScheduleDayGroup records mapped by this mapper.
    public function mapPageData(Page $page, array $aggregates): StorySchedulePageData
    {
        return new StorySchedulePageData(
            page: $page,
            groups: $this->mapScheduleGroups($aggregates),
        );
    }

    // Maps shared Story event aggregates into the day groups shown on the public Story schedule page.
    public function mapScheduleGroups(array $aggregates): array
    {
        $groupEntries = [];
        $groupOrder = [];

        foreach ($aggregates as $aggregate) {
            $this->appendAggregateEntries($aggregate, $groupEntries, $groupOrder);
        }

        return $this->buildSortedGroups($groupEntries, $groupOrder);
    }

    // Appends one Story event aggregate into the grouped Story schedule bucket structure.
    private function appendAggregateEntries(StoryEventAggregate $aggregate, array &$groupEntries, array &$groupOrder): void
    {
        if ($aggregate->page?->slug === null || $aggregate->page->slug === '' || $aggregate->sessions === []) {
            return;
        }

        foreach ($aggregate->sessions as $session) {
            $dayKey = $this->storyFormatter->formatDayKey($session);
            $dayLabel = $this->storyFormatter->formatDayLabel($session);
            $groupOrder[$dayKey] = $groupOrder[$dayKey] ?? $session->sessionDate;
            $groupEntries[$dayKey]['label'] = $dayLabel;
            $groupEntries[$dayKey]['entries'][] = $this->mapScheduleEntry($aggregate, $session, $dayKey, $dayLabel);
        }
    }

    // Maps one Story event aggregate and one Story session into a public Story schedule entry.
    private function mapScheduleEntry(StoryEventAggregate $aggregate, SessionWithLocation $session, string $dayKey, string $dayLabel): StoryScheduleEntry
    {
        return new StoryScheduleEntry(
            dayKey: $dayKey,
            dayLabel: $dayLabel,
            dayShortLabel: $this->storyFormatter->formatDayShortLabel($session),
            eventTitle: $aggregate->event->title,
            eventSummary: $this->storyFormatter->stringValue($aggregate->event->description),
            timeLabel: $this->storyFormatter->formatSessionTime($session),
            venueName: $session->locationName,
            venueAddress: $this->storyFormatter->formatVenueAddress($session),
            ageLabel: $this->storyFormatter->resolveAgeLabel($aggregate->sessions),
            languageLabel: $this->storyFormatter->resolveLanguageLabel($session),
            priceLabel: $this->storyFormatter->formatPriceRange($aggregate->prices),
            detailHref: '/stories/' . $aggregate->page->slug,
            detailLabel: 'View details',
            imagePath: $this->storyFormatter->resolveScheduleImagePath($aggregate->images, $aggregate->event->hero_image),
            imageAlt: $this->storyFormatter->firstNonEmpty([
                $this->storyFormatter->findImageByType($aggregate->images, 'card_image')?->altText ?? '',
                $aggregate->event->title,
            ]),
        );
    }

    // Builds and sorts the final Story schedule groups from the grouped entry buckets.
    private function buildSortedGroups(array $groupEntries, array $groupOrder): array
    {
        $groups = [];

        foreach ($groupEntries as $dayKey => $group) {
            $entries = $group['entries'] ?? [];
            usort($entries, fn(StoryScheduleEntry $left, StoryScheduleEntry $right): int => $this->compareEntries($left, $right));
            $groups[] = new StoryScheduleDayGroup(
                dayKey: (string) $dayKey,
                dayLabel: $this->storyFormatter->stringValue($group['label'] ?? null),
                anchorId: 'story-schedule-' . (string) $dayKey,
                entries: $entries,
            );
        }

        usort($groups, fn(StoryScheduleDayGroup $left, StoryScheduleDayGroup $right): int => strcmp($groupOrder[$left->dayKey] ?? '', $groupOrder[$right->dayKey] ?? ''));

        return $groups;
    }

    // Compares two Story schedule entries by time first and title second.
    private function compareEntries(StoryScheduleEntry $left, StoryScheduleEntry $right): int
    {
        $comparison = strcmp($left->timeLabel, $right->timeLabel);

        if ($comparison !== 0) {
            return $comparison;
        }

        return strcmp($left->eventTitle, $right->eventTitle);
    }
}
