<?php

namespace App\Services\Commerce\Order;

use App\Models\Database\Event\Event;
use App\Models\Database\Commerce\FestivalPass;
use App\Models\Database\Venue\Hall;
use App\Models\Database\Venue\Location;
use App\Models\Commerce\Order\OrderCatalog;
use App\Models\Commerce\Order\OrderCatalogPassOption;
use App\Models\Commerce\Order\OrderCatalogSessionOption;
use App\Models\Commerce\Order\OrderCatalogTicketOption;
use App\Models\Database\Event\Session;
use App\Models\Database\Commerce\TicketPrice;

final class OrderCatalogMapper
{
    /**
     * Builds the typed cart-selection catalog for one event.
     * Uses no extra mapper dependencies.
     *
     * @param Session[] $sessions
     * @param array<int, TicketPrice[]> $ticketPricesBySessionId
     * @param FestivalPass[] $festivalPasses
     * @param array<int, Location> $locationsById
     * @param array<int, Hall> $hallsById
     */
    public function mapEventDataToOrderCatalog(
        Event $event,
        array $sessions,
        array $ticketPricesBySessionId,
        array $festivalPasses,
        array $locationsById,
        array $hallsById,
    ): OrderCatalog {
        return new OrderCatalog(
            eventId: $event->id ?? 0,
            eventTitle: $event->title,
            eventSlug: $event->slug,
            eventType: (string) ($event->eventTypeName ?? ''),
            sessions: $this->mapSessions($sessions, $locationsById, $hallsById),
            ticketOptions: $this->mapTicketOptions($sessions, $ticketPricesBySessionId, $locationsById, $hallsById),
            passOptions: $this->mapPassOptions($festivalPasses),
        );
    }

    /**
     * Maps the event sessions into typed session options.
     * Uses no extra mapper dependencies.
     *
     * @param Session[] $sessions
     * @param array<int, Location> $locationsById
     * @param array<int, Hall> $hallsById
     * @return OrderCatalogSessionOption[]
     */
    private function mapSessions(array $sessions, array $locationsById, array $hallsById): array
    {
        $options = [];

        foreach ($sessions as $session) {
            $locationLabel = $this->locationLabel($session, $locationsById, $hallsById);
            $date = new \DateTimeImmutable($session->sessionDate);
            $timeLabel = substr($session->startTime, 0, 5) . ' - ' . substr($session->endTime, 0, 5);

            $options[] = new OrderCatalogSessionOption(
                sessionId: $session->id,
                label: $date->format('D d M Y') . ' · ' . $timeLabel . ' · ' . $locationLabel,
                dateLabel: $date->format('D d M Y'),
                timeLabel: $timeLabel,
                locationLabel: $locationLabel,
                availableSeats: $session->availableSeats,
            );
        }

        return $options;
    }

    /**
     * Maps DB ticket prices into typed add-to-cart options.
     * Uses no extra mapper dependencies.
     *
     * @param Session[] $sessions
     * @param array<int, TicketPrice[]> $ticketPricesBySessionId
     * @param array<int, Location> $locationsById
     * @param array<int, Hall> $hallsById
     * @return OrderCatalogTicketOption[]
     */
    private function mapTicketOptions(array $sessions, array $ticketPricesBySessionId, array $locationsById, array $hallsById): array
    {
        $options = [];

        foreach ($sessions as $session) {
            $locationLabel = $this->locationLabel($session, $locationsById, $hallsById);
            $date = new \DateTimeImmutable($session->sessionDate);
            $sessionLabel = $date->format('D d M Y') . ' · ' . substr($session->startTime, 0, 5) . ' · ' . $locationLabel;

            foreach ($ticketPricesBySessionId[$session->id] ?? [] as $ticketPrice) {
                if ($ticketPrice->finalPrice() <= 0.0) {
                    continue;
                }

                $options[] = new OrderCatalogTicketOption(
                    ticketPriceId: $ticketPrice->id,
                    sessionId: $session->id,
                    label: $ticketPrice->ticketType . ' · ' . $sessionLabel,
                    ticketTypeLabel: (string) ($ticketPrice->ticketType ?? 'Ticket'),
                    price: $ticketPrice->finalPrice(),
                );
            }
        }

        return $options;
    }

    /**
     * Maps shared festival passes into typed add-to-cart options.
     * Uses no extra mapper dependencies.
     *
     * @param FestivalPass[] $festivalPasses
     * @return OrderCatalogPassOption[]
     */
    private function mapPassOptions(array $festivalPasses): array
    {
        return array_map(
            static fn(FestivalPass $festivalPass): OrderCatalogPassOption => new OrderCatalogPassOption(
                festivalPassId: $festivalPass->id,
                title: $festivalPass->title,
                subtitle: (string) ($festivalPass->subtitle ?? ''),
                price: $festivalPass->price,
            ),
            $festivalPasses
        );
    }

    /**
     * Resolves the readable location label for one session.
     * Uses no extra mapper dependencies.
     *
     * @param array<int, Location> $locationsById
     * @param array<int, Hall> $hallsById
     */
    private function locationLabel(Session $session, array $locationsById, array $hallsById): string
    {
        $hall = $session->hallId !== null ? ($hallsById[$session->hallId] ?? null) : null;

        if ($hall !== null && trim((string) $hall->name) !== '') {
            return $hall->name;
        }

        return $locationsById[$session->locationId]->name ?? 'Venue';
    }
}
