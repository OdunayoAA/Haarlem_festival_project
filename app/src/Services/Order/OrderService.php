<?php

namespace App\Services\Order;

use App\Framework\Database;
use App\Models\Order;
use App\Models\Order\OrderCart;
use App\Models\Order\OrderCatalog;
use App\Models\Order\UserOrder;
use App\Models\OrderItem;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\FestivalPass\IFestivalPassRepository;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Hall\IHallRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use RuntimeException;

final class OrderService implements IOrderService
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new EventRepository(),
            new SessionRepository(),
            new TicketRepository(),
            new FestivalPassRepository(),
            new LocationRepository(),
            new HallRepository(),
            new OrderCatalogMapper(),
            OrderLineReader::createDefault(),
            OrderDeadlineManager::createDefault(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IEventRepository $eventRepository,
        private ISessionRepository $sessionRepository,
        private ITicketRepository $ticketRepository,
        private IFestivalPassRepository $festivalPassRepository,
        private ILocationRepository $locationRepository,
        private IHallRepository $hallRepository,
        private OrderCatalogMapper $orderCatalogMapper,
        private IOrderLineReader $orderLineReader,
        private IOrderDeadlineManager $orderDeadlineManager,
    ) {}

    /**
     * Returns the live cart quantity for the logged-in user.
     * Uses no mapper dependencies. 
     */
    public function countCartItems(int $userId): int
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        return $userId > 0 ? $this->orderRepository->countActiveCartItemsByUserId($userId) : 0;
    }

    /**
     * Loads the current editable cart and maps its items into readable order lines.
     * Uses OrderLineReader.
     */
    public function getCart(int $userId): OrderCart
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->orderRepository->findActiveCartByUserId($userId);

        if ($order === null) {
            return new OrderCart(null, 'pending', [], 0, 0.0);
        }

        $lines = $this->orderLineReader->map($this->orderItemRepository->findByOrderId($order->id ?? 0));

        return new OrderCart(
            orderId: $order->id,
            status: $order->status,
            lines: $lines,
            itemCount: array_sum(array_map(static fn($line): int => $line->quantity, $lines)),
            totalAmount: $order->totalAmount,
        );
    }

    /**
     * Loads the add-to-cart catalog for one event page.
     * Uses OrderCatalogMapper.
     */
    public function getCatalogForEvent(int $eventId): OrderCatalog
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $event = $this->requireEvent($eventId);
        $sessions = $this->sessionRepository->findByEventId($eventId);
        $sessionIds = array_map(static fn(Session $session): int => $session->id, $sessions);
        $locationIds = array_values(array_unique(array_map(static fn(Session $session): int => $session->locationId, $sessions)));
        $hallIds = array_values(array_unique(array_filter(array_map(static fn(Session $session): ?int => $session->hallId, $sessions))));

        return $this->orderCatalogMapper->map(
            event: $event,
            sessions: $sessions,
            ticketPricesBySessionId: $this->ticketRepository->findPricingBySessionIds($sessionIds),
            festivalPasses: $this->festivalPassRepository->findVisibleByEventTypeId($event->event_type_id),
            locationsById: $this->locationRepository->findByIds($locationIds),
            hallsById: $this->hallRepository->findByIds($hallIds),
        );
    }

    /**
     * Adds one session ticket selection into the current editable cart order.
     * Uses no mapper dependencies.
     */
    public function addTicketToCart(int $userId, int $ticketPriceId, int $quantity): void
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $quantity = $this->normalizeQuantity($quantity);
        $ticketPrice = $this->requirePaidTicketPrice($ticketPriceId);
        $session = $this->requireSession($ticketPrice->sessionId);

        $this->transaction(function () use ($userId, $ticketPrice, $session, $quantity): void {
            $order = $this->ensureActiveCart($userId);
            $existing = $this->orderItemRepository->findByOrderAndTicketPriceId($order->id ?? 0, $ticketPrice->id);
            $newQuantity = ($existing?->quantity ?? 0) + $quantity;

            $this->assertSessionCapacity($session, $newQuantity);
            $delta = $newQuantity - ($existing?->quantity ?? 0);
            if ($delta > 0) {
                $this->reserveSessionSeats($session, $delta);
            } elseif ($delta < 0) {
                $this->releaseSessionSeats($session->id ?? 0, abs($delta));
            }
            $this->storeTicketLine($order, $ticketPrice, $existing, $newQuantity);
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    /**
     * Adds one festival pass selection into the current editable cart order.
     * Uses no mapper dependencies.
     */
    public function addFestivalPassToCart(int $userId, int $festivalPassId, int $quantity): void
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $quantity = $this->normalizeQuantity($quantity);
        $festivalPass = $this->requireFestivalPass($festivalPassId);

        $this->transaction(function () use ($userId, $festivalPass, $quantity): void {
            $order = $this->ensureActiveCart($userId);
            $existing = $this->orderItemRepository->findByOrderAndFestivalPassId($order->id ?? 0, $festivalPass->id);
            $newQuantity = ($existing?->quantity ?? 0) + $quantity;

            $this->storeFestivalPassLine($order, $festivalPass->id, $festivalPass->price, $existing, $newQuantity);
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    /**
     * Updates one cart line quantity for the current editable order.
     * Uses no mapper dependencies.
     */
    public function updateCartItemQuantity(int $userId, int $orderItemId, int $quantity): void
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->requireActiveCart($userId);
        $orderItem = $this->requireOrderItem($order->id ?? 0, $orderItemId);

        $this->transaction(function () use ($order, $orderItem, $quantity): void {
            $session = null;
            $ticketPrice = null;

            if ($orderItem->sessionId !== null) {
                $session = $this->requireSession($orderItem->sessionId);
            } elseif ($orderItem->ticketPriceId !== null) {
                $ticketPrice = $this->requireTicketPrice($orderItem->ticketPriceId);
                $session = $this->requireSession($ticketPrice->sessionId);
            }

            if ($quantity <= 0) {
                if ($session !== null) {
                    $this->releaseSessionSeats($session->id ?? 0, $orderItem->quantity);
                }
                $this->orderItemRepository->delete($orderItem->id ?? 0);
                $this->refreshOrderTotal($order->id ?? 0);
                return;
            }

            if ($session !== null) {
                // Reset then reserve to the new quantity.
                $this->releaseSessionSeats($session->id ?? 0, $orderItem->quantity);
                $this->assertSessionCapacity($session, $quantity);
                $this->reserveSessionSeats($session, $quantity);
            }

            $this->orderItemRepository->update(new OrderItem(
                id: $orderItem->id,
                orderId: $orderItem->orderId,
                ticketPriceId: $orderItem->ticketPriceId,
                festivalPassId: $orderItem->festivalPassId,
                quantity: $quantity,
                unitPrice: $orderItem->unitPrice,
            ));
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    /**
     * Removes one cart line from the current editable order.
     * Uses no mapper dependencies.
     */
    public function removeCartItem(int $userId, int $orderItemId): void
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->requireActiveCart($userId);
        $orderItem = $this->requireOrderItem($order->id ?? 0, $orderItemId);

        $this->transaction(function () use ($order, $orderItem): void {
            if ($orderItem->sessionId !== null) {
                $this->releaseSessionSeats($orderItem->sessionId, $orderItem->quantity);
            }
            $this->orderItemRepository->delete($orderItem->id ?? 0);
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }


    /**
     * Resolves the reservation fee for one session and adds it to the cart.
     */
    public function addReservationSelectionToCart(int $userId, int $sessionId, int $adults, int $children, string $dietary): void
    {
        $ticketPrice = $this->ticketRepository->findReservationFeeBySessionId($sessionId);

        if ($ticketPrice === null) {
            throw new RuntimeException('Reservation option not found for the selected session.');
        }

        $this->addReservationToCart(
            $userId,
            $sessionId,
            $ticketPrice->id,
            $adults,
            $children,
            $dietary
        );
    }


    /**
     * Adds a reservation-fee line tied to a session into the cart.
     */
    public function addReservationToCart(
        int $userId,
        int $sessionId,
        int $ticketPriceId,
        int $adults,
        int $children,
        string $dietary,
        ?string $reservationDate = null
    ): void {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();

        $adults = max(0, $adults);
        $children = max(0, $children);

        $ticketPrice = $this->requireTicketPrice($ticketPriceId);
        $session = $this->requireSession($sessionId);

        if ($ticketPrice->sessionId !== $sessionId) {
            throw new RuntimeException('Reservation price does not match the selected session.');
        }

        $this->transaction(function () use ($userId, $ticketPrice, $session, $adults, $children, $dietary, $reservationDate): void {
            $order = $this->ensureActiveCart($userId);
            $quantity = max(1, $adults + $children);
            $this->reserveSessionSeats($session, $quantity);

            // One reservation line per add; no merging so each attempt stays distinct.
            $this->storeReservationLine(
                $order,
                $ticketPrice,
                $session,
                $adults,
                $children,
                $dietary,
                $reservationDate
            );

            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    /**
     * Loads the user's stored cart, pending-payment, and paid orders for My Program.
     * Uses no mapper dependencies.
     *
     * @return UserOrder[]
     */
    public function getUserOrders(int $userId): array
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $orders = $this->orderRepository->findByUserId($userId);

        if ($orders === []) {
            return [];
        }

        $itemsByOrderId = $this->orderItemRepository->findByOrderIdsGrouped(
            array_map(static fn(Order $order): int => $order->id ?? 0, $orders)
        );

        $userOrders = [];

        foreach ($orders as $order) {
            $userOrders[] = new UserOrder(
                orderId: $order->id ?? 0,
                status: $order->status,
                createdAt: (string) ($order->createdAt ?? ''),
                totalAmount: $order->totalAmount,
                lines: $this->orderLineReader->map($itemsByOrderId[$order->id ?? 0] ?? []),
            );
        }

        return $userOrders;
    }

    /**
     * Loads or creates the current editable cart for the user.
     * Uses no mapper dependencies.
     */
    private function ensureActiveCart(int $userId): Order
    {
        $existingOrder = $this->orderRepository->findActiveCartByUserId($userId);

        if ($existingOrder !== null) {
            return $existingOrder;
        }

        $orderId = $this->orderRepository->create(new Order(userId: $userId, totalAmount: 0.0, status: 'pending'));
        return $this->requireOrder($orderId);
    }

    /**
     * Loads the current editable cart or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireActiveCart(int $userId): Order
    {
        $order = $this->orderRepository->findActiveCartByUserId($userId);

        if ($order === null) {
            throw new RuntimeException('Your cart is empty.');
        }

        return $order;
    }

    /**
     * Stores one ticket line create-or-update operation.
     * Uses no mapper dependencies.
     */
    private function storeTicketLine(Order $order, TicketPrice $ticketPrice, ?OrderItem $existingOrderItem, int $quantity): void
    {
        if ($existingOrderItem !== null) {
            $this->orderItemRepository->update(new OrderItem(
                id: $existingOrderItem->id,
                orderId: $existingOrderItem->orderId,
                ticketPriceId: $ticketPrice->id,
                festivalPassId: null,
                quantity: $quantity,
                unitPrice: $ticketPrice->finalPrice(),
                sessionId: $ticketPrice->sessionId,
            ));
            return;
        }

        $this->orderItemRepository->create(new OrderItem(
            orderId: $order->id ?? 0,
            ticketPriceId: $ticketPrice->id,
            quantity: $quantity,
            unitPrice: $ticketPrice->finalPrice(),
            sessionId: $ticketPrice->sessionId,
        ));
    }

    private function storeReservationLine(
        Order $order,
        TicketPrice $ticketPrice,
        Session $session,
        int $adults,
        int $children,
        string $dietary,
        ?string $reservationDate = null
    ): void
    {
        $quantity = max(1, $adults + $children);

        $this->orderItemRepository->create(new OrderItem(
            orderId: $order->id ?? 0,
            ticketPriceId: $ticketPrice->id,
            quantity: $quantity,
            unitPrice: $ticketPrice->finalPrice(),
            reservationDate: $reservationDate ?? ($session->sessionDate ?? null),
            sessionId: $session->id ?? null,
            adults: $adults,
            children: $children,
            dietary: $dietary !== '' ? $dietary : null,
        ));
    }

    private function reserveSessionSeats(Session $session, int $quantity): void
    {
        $cap = max(1, (int) floor($session->totalSeats * 0.9));
        $allowedQuantity = min($session->availableSeats, $cap);

        if ($quantity > $allowedQuantity) {
            throw new RuntimeException('One of the selected sessions no longer has enough available seats.');
        }

        $this->sessionRepository->updateAvailableSeats(
            $session->id ?? 0,
            $session->availableSeats - $quantity
        );
    }

    private function releaseSessionSeats(int $sessionId, int $quantity): void
    {
        $session = $this->sessionRepository->findById($sessionId);

        if (!$session instanceof Session) {
            return;
        }

        $restored = min($session->totalSeats, $session->availableSeats + max(0, $quantity));
        $this->sessionRepository->updateAvailableSeats($sessionId, $restored);
    }

    /**
     * Stores one festival-pass line create-or-update operation.
     * Uses no mapper dependencies.
     */
    private function storeFestivalPassLine(Order $order, int $festivalPassId, float $unitPrice, ?OrderItem $existingOrderItem, int $quantity): void
    {
        if ($existingOrderItem !== null) {
            $this->orderItemRepository->update(new OrderItem(
                id: $existingOrderItem->id,
                orderId: $existingOrderItem->orderId,
                ticketPriceId: null,
                festivalPassId: $festivalPassId,
                quantity: $quantity,
                unitPrice: $unitPrice,
            ));
            return;
        }

        $this->orderItemRepository->create(new OrderItem(
            orderId: $order->id ?? 0,
            ticketPriceId: null,
            festivalPassId: $festivalPassId,
            quantity: $quantity,
            unitPrice: $unitPrice,
        ));
    }

    /**
     * Recalculates and stores the cart total directly from DB-backed order items.
     * Uses no mapper dependencies.
     */
    private function refreshOrderTotal(int $orderId): void
    {
        $order = $this->requireOrder($orderId);
        $orderItems = $this->orderItemRepository->findByOrderId($orderId);
        $totalAmount = 0.0;

        foreach ($orderItems as $orderItem) {
            $totalAmount += $orderItem->unitPrice * $orderItem->quantity;
        }

        $this->orderRepository->update(new Order(
            id: $order->id,
            userId: $order->userId,
            totalAmount: $totalAmount,
            status: $order->status,
            createdAt: $order->createdAt,
        ));
    }

    /**
     * Enforces session availability and the 90 percent per-order cap.
     * Uses no mapper dependencies.
     */
    private function assertSessionCapacity(Session $session, int $quantity): void
    {
        $cap = max(1, (int) floor($session->totalSeats * 0.9));
        $allowedQuantity = min($session->availableSeats, $cap);

        if ($quantity > $allowedQuantity) {
            throw new RuntimeException('This session does not have enough available seats for that quantity.');
        }
    }

    /**
     * Runs one cart write operation inside a DB transaction.
     * Uses no mapper dependencies.
     */
    private function transaction(callable $callback): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $callback();
            $pdo->commit();
        } catch (\Throwable $throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $throwable;
        }
    }

    /**
     * Loads one order by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireOrder(int $orderId): Order
    {
        $order = $this->orderRepository->findById($orderId);

        if ($order === null) {
            throw new RuntimeException('Order not found.');
        }

        return $order;
    }

    /**
     * Loads one ticket price by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireTicketPrice(int $ticketPriceId): TicketPrice
    {
        $ticketPrice = $this->ticketRepository->findById($ticketPriceId);

        if ($ticketPrice === null) {
            throw new RuntimeException('Ticket option not found.');
        }

        return $ticketPrice;
    }

    /**
     * Loads one paid ticket price by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requirePaidTicketPrice(int $ticketPriceId): TicketPrice
    {
        $ticketPrice = $this->requireTicketPrice($ticketPriceId);

        if ($ticketPrice->finalPrice() <= 0.0) {
            throw new RuntimeException('Free tickets cannot be added to the cart.');
        }

        return $ticketPrice;
    }

    /**
     * Loads one session by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireSession(int $sessionId): Session
    {
        $session = $this->sessionRepository->findById($sessionId);

        if ($session === null) {
            throw new RuntimeException('Session not found.');
        }

        return $session;
    }

    /**
     * Loads one festival pass by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireFestivalPass(int $festivalPassId)
    {
        $festivalPasses = $this->festivalPassRepository->findByIds([$festivalPassId]);
        $festivalPass = $festivalPasses[$festivalPassId] ?? null;

        if ($festivalPass === null) {
            throw new RuntimeException('Festival pass not found.');
        }

        return $festivalPass;
    }

    /**
     * Loads one event by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireEvent(int $eventId)
    {
        $event = $this->eventRepository->findById($eventId);

        if ($event === null) {
            throw new RuntimeException('Event not found.');
        }

        return $event;
    }

    /**
     * Loads one order item from the current cart or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireOrderItem(int $orderId, int $orderItemId): OrderItem
    {
        foreach ($this->orderItemRepository->findByOrderId($orderId) as $orderItem) {
            if (($orderItem->id ?? 0) === $orderItemId) {
                return $orderItem;
            }
        }

        throw new RuntimeException('Cart item not found.');
    }

    /**
     * Normalizes one requested quantity and rejects invalid values.
     * Uses no mapper dependencies.
     */
    private function normalizeQuantity(int $quantity): int
    {
        if ($quantity <= 0) {
            throw new RuntimeException('Quantity must be at least 1.');
        }

        return $quantity;
    }

    /**
     * Ensures that the user is logged in before cart access.
     * Uses no mapper dependencies.
     */
    private function assertLoggedIn(int $userId): void
    {
        if ($userId <= 0) {
            throw new RuntimeException('Please log in to manage your cart.');
        }
    }
}
