<?php

namespace App\Mappers\Page;

use App\Enum\SectionType;
use App\Models\Page\HomeLocationCard;
use App\Models\Page\HomeLocationsSectionData;
use App\Models\Page\HomeStatsSectionData;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Event\EventService;

final class PageHomeSectionMapper
{
    // This builds the typed homepage section data from the shared live event and session records.
    public function map(SectionType $type): ?object
    {
        $context = $this->buildContext();

        return match ($type) {
            SectionType::AboutSection => new HomeStatsSectionData(
                dayCount: $context['dayCount'],
                eventTypeCount: $context['eventTypeCount'],
                venueCount: $context['venueCount'],
            ),
            SectionType::Locations => new HomeLocationsSectionData(
                filters: $context['filters'],
                locations: $context['locations'],
            ),
            default => null,
        };
    }

    // This collects the homepage counters and location cards from the shared event and session data.
    private function buildContext(): array
    {
        $events = (new EventService())->findAll();
        $eventMap = [];
        $eventTypeNames = [];

        foreach ($events as $event) {
            if (($event->id ?? 0) <= 0) {
                continue;
            }

            $eventMap[$event->id] = $event;
            $eventTypeName = $this->eventTypeLabel($event->eventTypeName ?? null);

            if ($eventTypeName !== '') {
                $eventTypeNames[$eventTypeName] = $eventTypeName;
            }
        }

        $sessions = (new SessionRepository())->findByEventIds(array_keys($eventMap));
        $locations = (new LocationRepository())->findAll();
        $days = [];
        $usedLocationIds = [];
        $locationEventTypes = [];

        foreach ($sessions as $session) {
            $days[$session->sessionDate] = true;
            $eventTypeName = $this->eventTypeLabel($eventMap[$session->eventId]->eventTypeName ?? null);

            if ($eventTypeName === '' || ($session->locationId ?? 0) <= 0) {
                continue;
            }

            $usedLocationIds[$session->locationId] = true;
            $locationEventTypes[$session->locationId][$eventTypeName] = $eventTypeName;
        }

        $usedLocations = array_values(array_filter(
            $locations,
            static fn($location): bool => isset($usedLocationIds[$location->id ?? 0]),
        ));

        return [
            'dayCount' => count($days),
            'eventTypeCount' => count($eventTypeNames),
            'venueCount' => count($usedLocations),
            'filters' => $this->orderedFilters(array_values($eventTypeNames)),
            'locations' => array_map(
                fn($location): HomeLocationCard => new HomeLocationCard(
                    id: (int) $location->id,
                    name: trim((string) $location->name),
                    address: trim((string) $location->fullAddress()),
                    tags: $this->orderedFilters(array_values($locationEventTypes[$location->id] ?? [])),
                ),
                $usedLocations,
            ),
        ];
    }

    // This keeps the homepage event filters in the shared display order.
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

    // This normalizes one homepage event-type name into the shared public label.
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
