<?php

namespace App\Services\Story;

use App\Models\Image;
use App\Models\SessionWithLocation;
use App\Models\TicketPrice;

final class StoryFormatter
{
    // Finds the first Story image that matches the requested shared image type.
    public function findImageByType(array $images, string $imageType): ?Image
    {
        foreach ($images as $image) {
            if ($image->imageType === $imageType) {
                return $image;
            }
        }

        return null;
    }

    // Formats the shared Story price range into the public card and schedule label.
    public function formatPriceRange(array $prices): string
    {
        if ($prices === []) {
            return '';
        }

        $values = array_map(static fn(TicketPrice $price): float => $price->finalPrice(), $prices);
        $min = min($values);
        $max = max($values);

        if ($max <= 0.0) {
            return 'Pay as you like';
        }

        if ($min === $max) {
            return 'EUR ' . number_format($min, 2);
        }

        return 'EUR ' . number_format($min, 2) . ' - EUR ' . number_format($max, 2);
    }

    // Formats the shared Story session time label for landing and schedule cards.
    public function formatSessionTime(?SessionWithLocation $session): string
    {
        if ($session === null) {
            return '';
        }

        return substr($session->startTime, 0, 5) . ' - ' . substr($session->endTime, 0, 5);
    }

    // Formats the Story schedule day key from one shared Story session date.
    public function formatDayKey(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? strtolower(date('l', $timestamp)) : strtolower($session->sessionDate);
    }

    // Formats the Story day label from one shared Story session date.
    public function formatDayLabel(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? date('l', $timestamp) : $session->sessionDate;
    }

    // Formats the short Story schedule day label from one shared Story session date.
    public function formatDayShortLabel(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? strtoupper(date('D', $timestamp)) : strtoupper(substr($session->sessionDate, 0, 3));
    }

    // Formats the Story venue address line from one shared Story session location.
    public function formatVenueAddress(SessionWithLocation $session): string
    {
        return $this->firstNonEmpty([
            trim($session->locationAddress . ', ' . $session->locationCity, ', '),
            $session->locationAddress,
            $session->locationCity,
        ]);
    }

    // Resolves the Story landing language filter label from one shared Story session.
    public function resolveLandingLanguageFilter(SessionWithLocation $session): string
    {
        return match (strtoupper($this->stringValue($session->language))) {
            'NL' => 'Dutch',
            'ENG', 'EN' => 'English',
            default => '',
        };
    }

    // Resolves the Story landing age filter label from one shared Story session.
    public function resolveLandingAgeFilter(SessionWithLocation $session): string
    {
        $remarks = $this->stringValue($session->remarks);

        if ($remarks === '' || preg_match('/(\d+)(?:\+|\s*-\s*\d+)/', $remarks, $matches) !== 1) {
            return '';
        }

        return $matches[1] . '+';
    }

    // Resolves the Story schedule age label from the shared session remarks.
    public function resolveAgeLabel(array $sessions): string
    {
        foreach ($sessions as $session) {
            if ($session->remarks !== null && preg_match('/(\d+\+|\d+-\d+)/', $session->remarks, $matches) === 1) {
                return $matches[1];
            }
        }

        return '';
    }

    // Resolves the Story schedule language label from one shared Story session.
    public function resolveLanguageLabel(SessionWithLocation $session): string
    {
        return strtoupper($this->stringValue($session->language));
    }

    // Resolves the Story schedule card image path from the live shared image set.
    public function resolveScheduleImagePath(array $images, ?string $eventImage): string
    {
        if ($this->stringValue($eventImage) !== '') {
            return $this->normalizeImagePath($eventImage);
        }

        foreach (['card_image', 'detail_hero', 'gallery_1'] as $imageType) {
            foreach ($images as $image) {
                if ($image->imageType === $imageType && $image->fileName !== '') {
                    return $this->normalizeImagePath($image->fileName);
                }
            }
        }

        return $this->normalizeImagePath($this->firstNonEmpty([$eventImage]));
    }

    // Resolves one shared Story image path into the public URL used by the frontend.
    public function normalizeImagePath(mixed $value): string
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

    // Normalizes one shared Story value into a safe string.
    public function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    // Returns the first non-empty Story value from the given ordered list.
    public function firstNonEmpty(array $values): string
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

