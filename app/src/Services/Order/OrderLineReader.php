<?php

namespace App\Services\Order;

use App\Models\OrderItem;
use App\Models\Session;
use App\Models\TicketPrice;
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

final class OrderLineReader implements IOrderLineReader
{
    public static function createDefault(): self
    {
        return new self(
            new TicketRepository(),
            new SessionRepository(),
            new EventRepository(),
            new LocationRepository(),
            new FestivalPassRepository(),
            new EventTypeRepository(),
            new OrderLineMapper(),
        );
    }

    public function __construct(
        private ITicketRepository $ticketRepository,
        private ISessionRepository $sessionRepository,
        private IEventRepository $eventRepository,
        private ILocationRepository $locationRepository,
        private IFestivalPassRepository $festivalPassRepository,
        private IEventTypeRepository $eventTypeRepository,
        private OrderLineMapper $orderLineMapper,
    ) {}

    /**
     * Maps stored order items into readable order lines for cart, checkout, admin, and ticket flows.
     * Uses OrderLineMapper.
     *
     * @param OrderItem[] $orderItems
     * @return array<int, \App\Models\Order\OrderLine>
     */
    public function map(array $orderItems): array
    {
        if ($orderItems === []) {
            return [];
        }

        $ticketPricesById = $this->ticketRepository->findByIds($this->ticketPriceIds($orderItems));
        $sessionsById = $this->sessionRepository->findByIds($this->sessionIds($ticketPricesById));
        $eventsById = $this->eventRepository->findByIds($this->eventIds($sessionsById));
        $locationsById = $this->locationRepository->findByIds($this->locationIds($sessionsById));
        $festivalPassesById = $this->festivalPassRepository->findByIds($this->festivalPassIds($orderItems));

        return $this->orderLineMapper->map(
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
     * Collects the unique ticket-price ids from one order-item set.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     * @return int[]
     */
    private function ticketPriceIds(array $orderItems): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn(OrderItem $orderItem): ?int => $orderItem->ticketPriceId,
            $orderItems
        ))));
    }

    /**
     * Collects the unique festival-pass ids from one order-item set.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     * @return int[]
     */
    private function festivalPassIds(array $orderItems): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn(OrderItem $orderItem): ?int => $orderItem->festivalPassId,
            $orderItems
        ))));
    }

    /**
     * Collects the unique session ids from the loaded ticket-price map.
     * Uses no mapper dependencies.
     *
     * @param array<int, TicketPrice> $ticketPricesById
     * @return int[]
     */
    private function sessionIds(array $ticketPricesById): array
    {
        return array_values(array_unique(array_map(
            static fn(TicketPrice $ticketPrice): int => $ticketPrice->sessionId,
            $ticketPricesById
        )));
    }

    /**
     * Collects the unique event ids from the loaded session map.
     * Uses no mapper dependencies.
     *
     * @param array<int, Session> $sessionsById
     * @return int[]
     */
    private function eventIds(array $sessionsById): array
    {
        return array_values(array_unique(array_map(
            static fn(Session $session): int => $session->eventId,
            $sessionsById
        )));
    }

    /**
     * Collects the unique location ids from the loaded session map.
     * Uses no mapper dependencies.
     *
     * @param array<int, Session> $sessionsById
     * @return int[]
     */
    private function locationIds(array $sessionsById): array
    {
        return array_values(array_unique(array_map(
            static fn(Session $session): int => $session->locationId,
            $sessionsById
        )));
    }

    /**
     * Builds an event-type lookup keyed by id for festival-pass line mapping.
     * Uses no mapper dependencies.
     *
     * @return array<int, \App\Models\EventType>
     */
    private function eventTypesById(): array
    {
        $eventTypesById = [];

        foreach ($this->eventTypeRepository->findAll() as $eventType) {
            $eventTypesById[$eventType->id ?? 0] = $eventType;
        }

        return $eventTypesById;
    }
}
