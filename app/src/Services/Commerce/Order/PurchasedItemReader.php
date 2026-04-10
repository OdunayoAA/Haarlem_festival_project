<?php

namespace App\Services\Commerce\Order;

use App\Models\Database\Commerce\OrderItem;
use App\Models\Database\Event\Session;
use App\Models\Database\Commerce\TicketPrice;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\EventType\EventTypeRepository;
use App\Repositories\EventType\IEventTypeRepository;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\FestivalPass\IFestivalPassRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;

final class PurchasedItemReader
{
    public static function createWithDefaultDependencies(): self
    {
        return new self(
            new TicketRepository(),
            new SessionRepository(),
            new EventRepository(),
            new LocationRepository(),
            new FestivalPassRepository(),
            new EventTypeRepository(),
            new PurchasedItemMapper(),
        );
    }

    public function __construct(
        private ITicketRepository $ticketRepository,
        private ISessionRepository $sessionRepository,
        private IEventRepository $eventRepository,
        private ILocationRepository $locationRepository,
        private IFestivalPassRepository $festivalPassRepository,
        private IEventTypeRepository $eventTypeRepository,
        private PurchasedItemMapper $purchasedItemMapper,
    ) {}

    /**
     * @param OrderItem[] $orderItems
     * @return array<int, \App\Models\Commerce\Order\PurchasedItem>
     */
    // Maps stored order items into readable purchased items for cart, checkout, admin, and ticket flows. //
    // Uses PurchasedItemMapper. //
    public function mapOrderItemsToPurchasedItems(array $orderItems): array
    {
        if ($orderItems === []) {
            return [];
        }

        $ticketPricesById = $this->ticketRepository->findTicketPricesByIds($this->ticketPriceIds($orderItems));
        $sessionsById = $this->sessionRepository->findByIds($this->sessionIds($ticketPricesById));
        $eventsById = $this->eventRepository->findEventsByIds($this->eventIds($sessionsById));
        $locationsById = $this->locationRepository->findLocationsByIds($this->locationIds($sessionsById));
        $festivalPassesById = $this->festivalPassRepository->findByIds($this->festivalPassIds($orderItems));

        return $this->purchasedItemMapper->mapOrderItemsToPurchasedItems(
            orderItems: $orderItems,
            ticketPricesById: $ticketPricesById,
            sessionsById: $sessionsById,
            eventsById: $eventsById,
            locationsById: $locationsById,
            festivalPassesById: $festivalPassesById,
            eventTypesById: $this->eventTypesById(),
        );
    }

    /**
     * @param OrderItem[] $orderItems
     * @return int[]
     */
    // Collects the unique ticket-price ids from one order-item set. //
    // Uses no mapper dependencies. //
    private function ticketPriceIds(array $orderItems): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn(OrderItem $orderItem): ?int => $orderItem->ticketPriceId,
            $orderItems
        ))));
    }

    /**
     * @param OrderItem[] $orderItems
     * @return int[]
     */
    // Collects the unique festival-pass ids from one order-item set. //
    // Uses no mapper dependencies. //
    private function festivalPassIds(array $orderItems): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn(OrderItem $orderItem): ?int => $orderItem->festivalPassId,
            $orderItems
        ))));
    }

    /**
     * @param array<int, TicketPrice> $ticketPricesById
     * @return int[]
     */
    // Collects the unique session ids from the loaded ticket-price map. //
    // Uses no mapper dependencies. //
    private function sessionIds(array $ticketPricesById): array
    {
        return array_values(array_unique(array_map(
            static fn(TicketPrice $ticketPrice): int => $ticketPrice->sessionId,
            $ticketPricesById
        )));
    }

    /**
     * @param array<int, Session> $sessionsById
     * @return int[]
     */
    // Collects the unique event ids from the loaded session map. //
    // Uses no mapper dependencies. //
    private function eventIds(array $sessionsById): array
    {
        return array_values(array_unique(array_map(
            static fn(Session $session): int => $session->eventId,
            $sessionsById
        )));
    }

    /**
     * @param array<int, Session> $sessionsById
     * @return int[]
     */
    // Collects the unique location ids from the loaded session map. //
    // Uses no mapper dependencies. //
    private function locationIds(array $sessionsById): array
    {
        return array_values(array_unique(array_map(
            static fn(Session $session): int => $session->locationId,
            $sessionsById
        )));
    }

    /** @return array<int, \App\Models\Database\Event\EventType> */
    // Builds an event-type lookup keyed by id for festival-pass item mapping. //
    // Uses no mapper dependencies. //
    private function eventTypesById(): array
    {
        $eventTypesById = [];

        foreach ($this->eventTypeRepository->findAllEventTypes() as $eventType) {
            $eventTypesById[$eventType->id ?? 0] = $eventType;
        }

        return $eventTypesById;
    }
}



