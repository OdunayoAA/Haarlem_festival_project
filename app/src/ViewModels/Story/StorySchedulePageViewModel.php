<?php

namespace App\ViewModels\Story;

use App\Models\Public\Page\StoryLandingCardsContent;
use App\Models\Public\Page\StoryLandingInfoContent;
use App\Models\Public\Page\StorySchedulePageData;

final class StorySchedulePageViewModel
{
    /**
     * @param StoryScheduleDayGroupViewModel[] $groups
     */
    public function __construct(
        public string $heading,
        public string $subtitle,
        public string $backLabel,
        public string $backHref,
        public string $filtersLabel,
        public string $noticeTitle,
        public string $noticeBody,
        public string $noticeFootnote,
        public array $groups,
        public string $topHref = '#story-schedule-top',
        public string $title = 'Stories Schedule - Haarlem Festival',
        public string $css = '/css/story/schedulePage.css',
    ) {}

    // Maps the typed Story schedule data into the render-ready schedule page viewmodel.
    public static function fromData(StorySchedulePageData $data): self
    {
        $infoSection = self::findFirstSection($data->page->sections, 'story_info');
        $cardsSection = self::findFirstSection($data->page->sections, 'story_cards');
        $infoContent = StoryLandingInfoContent::fromPayload(self::decodePayload($infoSection?->content));
        $cardsContent = StoryLandingCardsContent::fromPayload(self::decodePayload($cardsSection?->content));

        return new self(
            heading: self::stringValue($data->page->title) . ' - Full schedule',
            subtitle: $cardsContent->introBody,
            backLabel: 'Back',
            backHref: '/stories',
            filtersLabel: $cardsContent->filtersLabel,
            noticeTitle: $infoContent->budgetTitle,
            noticeBody: $infoContent->budgetBody,
            noticeFootnote: '',
            groups: array_map(
                static fn(\App\Models\Public\Page\StoryScheduleDayGroup $group): StoryScheduleDayGroupViewModel => new StoryScheduleDayGroupViewModel(
                    dayKey: $group->dayKey,
                    dayLabel: $group->dayLabel,
                    anchorId: $group->anchorId,
                    rows: array_map(
                        static fn(\App\Models\Public\Page\StoryScheduleEntry $entry): StoryScheduleRowViewModel => new StoryScheduleRowViewModel(
                            eventTitle: $entry->eventTitle,
                            eventSummary: $entry->eventSummary,
                            dayShortLabel: $entry->dayShortLabel,
                            timeLabel: $entry->timeLabel,
                            venueName: $entry->venueName,
                            venueAddress: $entry->venueAddress,
                            ageLabel: $entry->ageLabel,
                            languageLabel: $entry->languageLabel,
                            priceLabel: $entry->priceLabel,
                            detailHref: $entry->detailHref,
                            detailLabel: $entry->detailLabel,
                            imagePath: $entry->imagePath,
                            imageAlt: $entry->imageAlt,
                        ),
                        $group->entries
                    ),
                ),
                $data->groups
            ),
            title: self::stringValue($data->page->title) . ' Schedule',
        );
    }

    // Finds the first Story schedule section for the requested section type.
    private static function findFirstSection(array $sections, string $sectionType): ?\App\Models\Database\Content\PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $sectionType) {
                return $section;
            }
        }

        return null;
    }

    /** @return array<string, mixed> */
    // Decodes one stored Story schedule section payload into an array.
    private static function decodePayload(?string $value): array
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);
        return is_array($decoded) ? $decoded : [];
    }

    // Normalizes one Story schedule payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
