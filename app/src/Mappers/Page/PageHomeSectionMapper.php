<?php

namespace App\Mappers\Page;

use App\Models\Public\Page\HomeLocationCard;
use App\Models\Public\Page\HomeLocationsSectionData;
use App\Models\Public\Page\HomeStatsSectionData;

final class PageHomeSectionMapper
{
    // Builds the homepage stats section. //
    public function buildStats(array $events, array $sessions): HomeStatsSectionData
    {
        return new HomeStatsSectionData(
            dayCount: $this->dayCount($sessions),
            eventTypeCount: count($this->eventTypeNames($events)),
            venueCount: count($this->usedLocationIds($events, $sessions)),
        );
    }

    // Builds the homepage location section. //
    public function buildLocations(array $events, array $sessions, array $locations): HomeLocationsSectionData
    {
        $eventTypes = $this->eventTypeNames($events);
        $locationEventTypes = $this->locationEventTypes($events, $sessions);
        $usedLocationIds = $this->usedLocationIds($events, $sessions);
        $usedLocations = array_values(array_filter(
            $locations,
            static fn($location): bool => isset($usedLocationIds[$location->id ?? 0]),
        ));

        return new HomeLocationsSectionData(
            filters: $this->orderedFilters(array_values($eventTypes)),
            locations: array_map(
                fn($location): HomeLocationCard => new HomeLocationCard(
                    id: (int) $location->id,
                    name: trim((string) $location->name),
                    address: trim((string) $location->fullAddress()),
                    lat: $location->lat !== null ? (float) $location->lat : null,
                    lng: $location->lng !== null ? (float) $location->lng : null,
                    tags: $this->orderedFilters(array_values($locationEventTypes[$location->id] ?? [])),
                ),
                $usedLocations,
            ),
        );
    }

    // Collects the event type labels used on the homepage. //
    private function eventTypeNames(array $events): array
    {
        $eventTypeNames = [];

        foreach ($events as $event) {
            $eventTypeName = $this->eventTypeLabel($event->eventTypeName ?? null);

            if ($eventTypeName !== '') {
                $eventTypeNames[$eventTypeName] = $eventTypeName;
            }
        }

        return $eventTypeNames;
    }

    // Collects the homepage location tags keyed by location id. //
    private function locationEventTypes(array $events, array $sessions): array
    {
        $eventMap = $this->eventMap($events);
        $locationEventTypes = [];

        foreach ($sessions as $session) {
            $eventTypeName = $this->eventTypeLabel($eventMap[$session->eventId]->eventTypeName ?? null);

            if ($eventTypeName === '' || ($session->locationId ?? 0) <= 0) {
                continue;
            }

            $locationEventTypes[$session->locationId][$eventTypeName] = $eventTypeName;
        }

        return $locationEventTypes;
    }

    // Collects the location ids used by the live homepage sessions. //
    private function usedLocationIds(array $events, array $sessions): array
    {
        $eventMap = $this->eventMap($events);
        $usedLocationIds = [];

        foreach ($sessions as $session) {
            $eventTypeName = $this->eventTypeLabel($eventMap[$session->eventId]->eventTypeName ?? null);

            if ($eventTypeName === '' || ($session->locationId ?? 0) <= 0) {
                continue;
            }

            $usedLocationIds[$session->locationId] = true;
        }

        return $usedLocationIds;
    }

    // Collects the live homepage day count. //
    private function dayCount(array $sessions): int
    {
        $days = [];

        foreach ($sessions as $session) {
            $days[$session->sessionDate] = true;
        }

        return count($days);
    }

    // Keys the homepage events by id. //
    private function eventMap(array $events): array
    {
        $eventMap = [];

        foreach ($events as $event) {
            if (($event->id ?? 0) > 0) {
                $eventMap[(int) $event->id] = $event;
            }
        }

        return $eventMap;
    }

    // Keeps the homepage event filters in the shared display order. //
    private function orderedFilters(array $filters): array
    {
        $preferredOrder = ['Jazz', 'Dance', 'Yummy', 'Stories', 'History'];
        $ordered = [];

        foreach ($preferredOrder as $label) {
            if (in_array($label, $filters, true)) {
                $ordered[] = $label;
            }
        }

        foreach ($filters as $label) {
            if (!in_array($label, $ordered, true)) {
                $ordered[] = $label;
            }
        }

        return $ordered;
    }

    // Normalizes the homepage event type label. //
    private function eventTypeLabel(?string $value): string
    {
        return match (strtolower(trim((string) $value))) {
            'jazz' => 'Jazz',
            'dance' => 'Dance',
            'yummy' => 'Yummy',
            'stories' => 'Stories',
            'history' => 'History',
            default => trim((string) $value),
        };
    }
}
