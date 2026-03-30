<?php

namespace App\Mappers\Page;

use App\Models\SessionWithLocation;
use App\Models\Page\StoryScheduleEntry;

final class PageStoryPresentationMapper
{
    public function __construct(private ?PageAssetPathMapper $assetPathMapper = null)
    {
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
    }

    // This formats the shared Story ticket prices into one public label used by the story page mappers.
    public function formatPriceRange(array $prices): string
    {
        if ($prices === []) {
            return '';
        }

        $values = array_map(static fn($price): float => $price->finalPrice(), $prices);
        $min = min($values);
        $max = max($values);

        if ($max <= 0.0) {
            return 'Pay as you like';
        }

        return $min === $max
            ? 'EUR ' . number_format($min, 2)
            : 'EUR ' . number_format($min, 2) . ' - EUR ' . number_format($max, 2);
    }

    // This formats one Story session time range into the shared public label.
    public function formatSessionTime(?SessionWithLocation $session): string
    {
        return $session === null ? '' : substr($session->startTime, 0, 5) . ' - ' . substr($session->endTime, 0, 5);
    }

    // This formats the schedule day key for one Story session.
    public function dayKey(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? strtolower(date('l', $timestamp)) : strtolower($session->sessionDate);
    }

    // This formats the schedule day label for one Story session.
    public function dayLabel(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? date('l', $timestamp) : $session->sessionDate;
    }

    // This formats the short Story schedule day label for one session.
    public function dayShortLabel(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? strtoupper(date('D', $timestamp)) : strtoupper(substr($session->sessionDate, 0, 3));
    }

    // This formats one Story venue address line from the shared location fields.
    public function venueAddress(SessionWithLocation $session): string
    {
        return $this->firstNonEmpty([
            trim($session->locationAddress . ', ' . $session->locationCity, ', '),
            $session->locationAddress,
            $session->locationCity,
        ]);
    }

    // This resolves the Story landing day filters from the live session list.
    public function landingDayFilters(array $sessions): array
    {
        $labels = [];

        foreach ($sessions as $session) {
            $day = $this->dayLabel($session);

            if ($day !== '' && !in_array($day, $labels, true)) {
                $labels[] = $day;
            }
        }

        return $labels;
    }

    // This resolves the Story landing language filters from the live session list.
    public function landingLanguageFilters(array $sessions): array
    {
        $labels = [];

        foreach ($sessions as $session) {
            $language = strtoupper(trim((string) $session->language));

            if ($language !== '' && !in_array($language, $labels, true)) {
                $labels[] = $language;
            }
        }

        return $labels;
    }

    // This resolves the Story landing age filter shared by one grouped Story card.
    public function landingAgeFilter(array $sessions): string
    {
        foreach ($sessions as $session) {
            if (preg_match('/(\d+)(?:\+|\s*-\s*\d+)/', trim((string) $session->remarks), $matches) === 1) {
                return $matches[1] . '+';
            }
        }

        return '';
    }

    // This resolves the Story schedule age label from the session remarks.
    public function ageLabel(array $sessions): string
    {
        foreach ($sessions as $session) {
            if ($session->remarks !== null && preg_match('/(\d+\+|\d+-\d+)/', $session->remarks, $matches) === 1) {
                return $matches[1];
            }
        }

        return '';
    }

    // This resolves the Story schedule image path from the normalized live image set or event hero.
    public function scheduleImagePath(array $images, ?string $eventImage): string
    {
        $eventPath = $this->normalizePublicImagePath($eventImage);

        if ($eventPath !== '') {
            return $eventPath;
        }

        foreach (['card_image', 'detail_hero', 'gallery_1'] as $imageType) {
            foreach ($images as $image) {
                if ($image->imageType === $imageType && $image->fileName !== '') {
                    return $this->normalizePublicImagePath($image->fileName);
                }
            }
        }

        return '';
    }

    // This compares two Story schedule entries by time first and title second.
    public function compareEntries(StoryScheduleEntry $left, StoryScheduleEntry $right): int
    {
        $comparison = strcmp($left->timeLabel, $right->timeLabel);

        return $comparison !== 0 ? $comparison : strcmp($left->eventTitle, $right->eventTitle);
    }

    // This normalizes one stored Story image value into the shared public image path format.
    private function normalizePublicImagePath(?string $value): string
    {
        $path = trim((string) $value);

        return $path === '' ? '' : $this->assetPathMapper->normalizeStoredImagePath($path);
    }

    // This returns the first non-empty shared Story value from one ordered list.
    private function firstNonEmpty(array $values): string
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
