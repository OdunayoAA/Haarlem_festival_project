<?php

namespace App\ViewModels\Story;

use App\Models\Story\StoryLandingAboutContent;
use App\Models\Story\StoryLandingCardsContent;
use App\Models\Story\StoryLandingInfoContent;
use App\Models\Story\StorySchedulePageData;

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

    public static function fromData(StorySchedulePageData $data): self
    {
        $aboutSection = self::findFirstSection($data->page->sections, 'about_section');
        $infoSection = self::findFirstSection($data->page->sections, 'story_info');
        $cardsSection = self::findFirstSection($data->page->sections, 'story_cards');
        $aboutContent = StoryLandingAboutContent::fromPayload(self::decodePayload($aboutSection?->content));
        $infoContent = self::resolveInfoContent($infoSection, $aboutContent);
        $cardsContent = StoryLandingCardsContent::fromPayload(self::decodePayload($cardsSection?->content));

        return new self(
            heading: trim((string) ($data->page->title ?? 'Stories')) . ' - Full schedule',
            subtitle: self::firstNonEmpty([
                $cardsContent->introBody,
                $aboutContent->body,
                $aboutContent->paragraphOne,
            ]),
            backLabel: 'Back',
            backHref: '/stories',
            filtersLabel: $cardsContent->filtersLabel,
            noticeTitle: $infoContent->budgetTitle,
            noticeBody: $infoContent->budgetBody,
            noticeFootnote: $cardsContent->promoBody,
            groups: array_map(
                static fn(\App\Models\Story\StoryScheduleDayGroup $group): StoryScheduleDayGroupViewModel => new StoryScheduleDayGroupViewModel(
                    dayKey: $group->dayKey,
                    dayLabel: $group->dayLabel,
                    anchorId: $group->anchorId,
                    rows: array_map(
                        static fn(\App\Models\Story\StoryScheduleEntry $entry): StoryScheduleRowViewModel => new StoryScheduleRowViewModel(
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
            title: trim((string) ($data->page->title ?? 'Stories')) . ' Schedule',
        );
    }

    private static function findFirstSection(array $sections, string $sectionType): ?\App\Models\PageSection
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

    // Resolves the Story landing info copy for schedule notices while the CMS data is transitioning.
    private static function resolveInfoContent(?\App\Models\PageSection $infoSection, StoryLandingAboutContent $aboutContent): StoryLandingInfoContent
    {
        $payload = StoryLandingInfoContent::fromPayload(self::decodePayload($infoSection?->content));

        if (self::firstNonEmpty([
            $payload->budgetTitle,
            $payload->budgetBody,
            $payload->expectTitle,
            $payload->expectBody,
            $payload->buttonLabel,
        ]) !== '') {
            return $payload;
        }

        return StoryLandingInfoContent::fromLegacyAboutContent($aboutContent);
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