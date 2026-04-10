<?php

namespace App\Services\Commerce\Order;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\UnauthorizedException;
use App\Exceptions\ValidationException;
use App\Framework\Database;
use App\Models\Database\Event\Event;
use App\Models\Database\Commerce\FestivalPass;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\OrderCart;
use App\Models\Commerce\Order\OrderCatalog;
use App\Models\Commerce\Order\UserOrder;
use App\Models\Database\Commerce\OrderItem;
use App\Models\Database\Event\Session;
use App\Models\Database\Commerce\TicketPrice;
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

final class OrderService implements IOrderService
{
    // Builds the default order service dependencies. //
    public static function createWithDefaultDependencies(): self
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
            PurchasedItemReader::createWithDefaultDependencies(),
        );
    }

    // Stores the shared order dependencies. //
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
        private PurchasedItemReader $purchasedItemReader,
    ) {}

    // Returns the current cart quantity for one logged-in user. //
    public function countCartItems(int $userId): int
    {
        return $userId > 0 ? $this->orderRepository->countActiveCartItemsByUserId($userId) : 0;
    }

    // Loads the current editable cart and maps its purchased items. //
    public function getCart(int $userId): OrderCart
    {
        $this->assertLoggedIn($userId);
        $order = $this->orderRepository->findActiveCartByUserId($userId);

        if ($order === null) {
            return new OrderCart(null, 'cart', [], 0, 0.0);
        }

        $purchasedItems = $this->purchasedItemReader->mapOrderItemsToPurchasedItems($this->orderItemRepository->findOrderItemsByOrderId($order->id ?? 0));
        return new OrderCart($order->id, $order->status, $purchasedItems, $this->countPurchasedItemQuantities($purchasedItems), $order->totalAmount);
    }

    // Loads the add-to-cart catalog for one event page. //
    public function getCatalogForEvent(int $eventId): OrderCatalog
    {
        $event = $this->requireEvent($eventId);
        $sessions = $this->sessionRepository->findByEventId($eventId);
        $sessionIds = array_map(static fn(Session $session): int => $session->id, $sessions);
        $locationIds = array_values(array_unique(array_map(static fn(Session $session): int => $session->locationId, $sessions)));
        $hallIds = array_values(array_unique(array_filter(array_map(static fn(Session $session): ?int => $session->hallId, $sessions))));

        return $this->orderCatalogMapper->mapEventDataToOrderCatalog(
            event: $event,
            sessions: $sessions,
            ticketPricesBySessionId: $this->ticketRepository->findTicketPricesBySessionIds($sessionIds),
            festivalPasses: $this->festivalPassRepository->findVisibleByEventTypeId($event->event_type_id),
            locationsById: $this->locationRepository->findLocationsByIds($locationIds),
            hallsById: $this->hallRepository->findHallsByIds($hallIds),
        );
    }

    // Adds one ticket selection into the current cart. //
    public function addTicketToCart(int $userId, int $ticketPriceId, int $quantity): void
    {
        $this->assertLoggedIn($userId);
        $quantity = $this->normalizeQuantity($quantity);
        $ticketPrice = $this->requireTicketPrice($ticketPriceId);
        $session = $this->requireSession($ticketPrice->sessionId);
        $this->assertReservableTicketPrice($ticketPrice);

        $this->runInTransaction(function () use ($userId, $ticketPrice, $session, $quantity): void {
            $order = $this->ensureActiveCart($userId);
            $existing = $this->orderItemRepository->findByOrderAndTicketPriceId($order->id ?? 0, $ticketPrice->id);
            $targetQuantity = ($existing?->quantity ?? 0) + $quantity;
            $this->assertSessionCapacity($session->id ?? 0, $order->id ?? 0, $targetQuantity, $existing?->id);
            $this->storeTicketLine($order, $ticketPrice, $session, $existing, $targetQuantity);
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    // Adds one festival pass selection into the current cart. //
    public function addFestivalPassToCart(int $userId, int $festivalPassId, int $quantity): void
    {
        $this->assertLoggedIn($userId);
        $quantity = $this->normalizeQuantity($quantity);
        $festivalPass = $this->requireFestivalPass($festivalPassId);

        $this->runInTransaction(function () use ($userId, $festivalPass, $quantity): void {
            $order = $this->ensureActiveCart($userId);
            $existing = $this->orderItemRepository->findByOrderAndFestivalPassId($order->id ?? 0, $festivalPass->id);
            $newQuantity = ($existing?->quantity ?? 0) + $quantity;
            $this->storeFestivalPassLine($order, $festivalPass->id, $festivalPass->price, $existing, $newQuantity);
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    // Updates one cart line quantity or removes it when quantity is zero. //
    public function updateCartItemQuantity(int $userId, int $orderItemId, int $quantity): void
    {
        $this->assertLoggedIn($userId);
        $order = $this->requireActiveCart($userId);
        $item = $this->requireOrderItem($order->id ?? 0, $orderItemId);

        $this->runInTransaction(function () use ($order, $item, $quantity): void {
            if ($quantity <= 0) {
                $this->orderItemRepository->deleteOrderItemById($item->id ?? 0);
                $this->refreshOrderTotal($order->id ?? 0);
                return;
            }

            $this->assertUpdatedQuantityFits($order, $item, $quantity);
            $item->quantity = $quantity;
            $this->orderItemRepository->updateOrderItem($item);
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    // Removes one cart line from the current cart. //
    public function removeCartItem(int $userId, int $orderItemId): void
    {
        $this->assertLoggedIn($userId);
        $order = $this->requireActiveCart($userId);
        $item = $this->requireOrderItem($order->id ?? 0, $orderItemId);

        $this->runInTransaction(function () use ($order, $item): void {
            $this->orderItemRepository->deleteOrderItemById($item->id ?? 0);
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    // Resolves the reservation fee for one session and adds it to the cart. //
    public function addReservationSelectionToCart(int $userId, int $sessionId, int $adults, int $children, string $dietary): void
    {
        $ticketPrice = $this->ticketRepository->findReservationFeeBySessionId($sessionId);

        if ($ticketPrice === null) {
            throw new NotFoundException('Reservation option not found for the selected session.');
        }

        $this->addReservationToCart($userId, $sessionId, $ticketPrice->id, $adults, $children, $dietary);
    }

    // Adds one reservation line tied to a session into the cart. //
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
        $ticketPrice = $this->requireTicketPrice($ticketPriceId);
        $session = $this->requireSession($sessionId);
        $quantity = max(1, max(0, $adults) + max(0, $children));

        if ($ticketPrice->sessionId !== $sessionId) {
            throw new ConflictException('Reservation price does not match the selected session.');
        }

        $this->runInTransaction(function () use ($userId, $ticketPrice, $session, $adults, $children, $dietary, $reservationDate, $quantity): void {
            $order = $this->ensureActiveCart($userId);
            $this->assertSessionCapacity($session->id ?? 0, $order->id ?? 0, $quantity);
            $this->orderItemRepository->createOrderItem($this->newReservationItem($order, $ticketPrice, $session, $adults, $children, $dietary, $reservationDate, $quantity));
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    // Updates adults, children, and dietary on an existing reservation line. //
    public function updateReservationDetails(int $userId, int $orderItemId, int $adults, int $children, string $dietary): void
    {
        $this->assertLoggedIn($userId);
        $order = $this->requireActiveCart($userId);
        $item = $this->requireOrderItem($order->id ?? 0, $orderItemId);
        $newQuantity = max(1, $adults) + max(0, $children);

        $this->runInTransaction(function () use ($order, $item, $adults, $children, $dietary, $newQuantity): void {
            $this->assertUpdatedQuantityFits($order, $item, $newQuantity);
            $item->adults = max(1, $adults);
            $item->children = max(0, $children);
            $item->dietary = $dietary;
            $item->quantity = $newQuantity;
            $this->orderItemRepository->updateOrderItem($item);
            $this->refreshOrderTotal($order->id ?? 0);
        });
    }

    // Loads the user's placed orders for My Program. //
    public function getUserOrders(int $userId): array
    {
        $this->assertLoggedIn($userId);
        $orders = $this->orderRepository->findOrdersByUserId($userId);

        if ($orders === []) {
            return [];
        }

        $itemsByOrderId = $this->orderItemRepository->findOrderItemsGroupedByOrderId(array_map(static fn(Order $order): int => $order->id ?? 0, $orders));
        return array_map(fn(Order $order): UserOrder => $this->mapOrderToUserSummary($order, $itemsByOrderId), $orders);
    }

    // Loads or creates the current editable cart for one user. //
    private function ensureActiveCart(int $userId): Order
    {
        $existingOrder = $this->orderRepository->findActiveCartByUserId($userId);

        if ($existingOrder !== null) {
            return $existingOrder;
        }

        $orderId = $this->orderRepository->createOrder(new Order(userId: $userId, totalAmount: 0.0, status: 'cart'));
        return $this->requireOrder($orderId);
    }

    // Loads the current cart or throws a business error. //
    private function requireActiveCart(int $userId): Order
    {
        $order = $this->orderRepository->findActiveCartByUserId($userId);

        if ($order === null) {
            throw new ConflictException('Your cart is empty.');
        }

        return $order;
    }

    // Stores one ticket line create-or-update operation. //
    private function storeTicketLine(Order $order, TicketPrice $ticketPrice, Session $session, ?OrderItem $existing, int $quantity): void
    {
        if ($existing !== null) {
            $existing->quantity = $quantity;
            $this->orderItemRepository->updateOrderItem($existing);
            return;
        }

        $this->orderItemRepository->createOrderItem(new OrderItem(
            orderId: $order->id ?? 0,
            ticketPriceId: $ticketPrice->id,
            quantity: $quantity,
            unitPrice: $ticketPrice->finalPrice(),
            sessionId: $session->id ?? 0,
        ));
    }

    // Stores one festival-pass line create-or-update operation. //
    private function storeFestivalPassLine(Order $order, int $festivalPassId, float $unitPrice, ?OrderItem $existing, int $quantity): void
    {
        if ($existing !== null) {
            $existing->quantity = $quantity;
            $this->orderItemRepository->updateOrderItem($existing);
            return;
        }

        $this->orderItemRepository->createOrderItem(new OrderItem(
            orderId: $order->id ?? 0,
            festivalPassId: $festivalPassId,
            quantity: $quantity,
            unitPrice: $unitPrice,
        ));
    }

    // Builds one new reservation order item. //
    private function newReservationItem(Order $order, TicketPrice $ticketPrice, Session $session, int $adults, int $children, string $dietary, ?string $reservationDate, int $quantity): OrderItem
    {
        return new OrderItem(
            orderId: $order->id ?? 0,
            ticketPriceId: $ticketPrice->id,
            quantity: $quantity,
            unitPrice: $ticketPrice->finalPrice(),
            reservationDate: $reservationDate ?? $session->sessionDate,
            sessionId: $session->id ?? 0,
            adults: max(0, $adults),
            children: max(0, $children),
            dietary: $dietary !== '' ? $dietary : null,
        );
    }

    // Recalculates and stores the cart total from DB-backed order items. //
    private function refreshOrderTotal(int $orderId): void
    {
        $order = $this->requireOrder($orderId);
        $orderItems = $this->orderItemRepository->findOrderItemsByOrderId($orderId);
        $totalAmount = array_reduce($orderItems, fn(float $carry, OrderItem $item): float => $carry + ($item->unitPrice * $item->quantity), 0.0);
        $this->orderRepository->updateOrder(new Order($order->id, $order->userId, $totalAmount, $order->status, $order->createdAt));
    }

    // Verifies that the requested line quantity still fits the live paid-only availability. //
    private function assertUpdatedQuantityFits(Order $order, OrderItem $item, int $quantity): void
    {
        if ($item->sessionId === null) {
            return;
        }

        $this->assertSessionCapacity($item->sessionId, $order->id ?? 0, $quantity, $item->id);
    }

    // Verifies that the cart quantity for one session fits the live available seats. //
    private function assertSessionCapacity(int $sessionId, int $orderId, int $targetQuantity, ?int $excludedOrderItemId = null): void
    {
        $session = $this->requireSession($sessionId);
        $otherQuantity = $this->sessionQuantityInOrder($orderId, $sessionId, $excludedOrderItemId);

        if (($otherQuantity + $targetQuantity) > $session->availableSeats) {
            throw new ConflictException('Not enough seats available.');
        }
    }

    // Counts the current cart quantity already selected for one session. //
    private function sessionQuantityInOrder(int $orderId, int $sessionId, ?int $excludedOrderItemId = null): int
    {
        $items = $this->orderItemRepository->findOrderItemsByOrderId($orderId);
        $total = 0;

        foreach ($items as $item) {
            if ($item->sessionId !== $sessionId || $item->id === $excludedOrderItemId) {
                continue;
            }

            $total += $item->quantity;
        }

        return $total;
    }

    // Builds one user-order model from the stored order and its purchased items. //
    private function mapOrderToUserSummary(Order $order, array $itemsByOrderId): UserOrder
    {
        return new UserOrder(
            orderId: $order->id ?? 0,
            status: $order->status,
            createdAt: (string) ($order->createdAt ?? ''),
            totalAmount: $order->totalAmount,
            lines: $this->purchasedItemReader->mapOrderItemsToPurchasedItems($itemsByOrderId[$order->id ?? 0] ?? []),
        );
    }

    // Counts the visible quantity in one mapped cart. //
    private function countPurchasedItemQuantities(array $purchasedItems): int
    {
        return array_sum(array_map(static fn($line): int => $line->quantity, $purchasedItems));
    }

    // Loads one ticket price by id or throws a business error. //
    private function requireTicketPrice(int $ticketPriceId): TicketPrice
    {
        $ticketPrice = $this->ticketRepository->findTicketPriceById($ticketPriceId);

        if ($ticketPrice === null) {
            throw new NotFoundException('Ticket option not found.');
        }

        return $ticketPrice;
    }

    // Rejects invalid ticket prices from the checkout flow. //
    private function assertReservableTicketPrice(TicketPrice $ticketPrice): void
    {
        if ($ticketPrice->finalPrice() < 0.0) {
            throw new ConflictException('Ticket prices cannot be negative.');
        }
    }

    // Loads one session by id or throws a business error. //
    private function requireSession(int $sessionId): Session
    {
        $session = $this->sessionRepository->findById($sessionId);

        if ($session === null) {
            throw new NotFoundException('Session not found.');
        }

        return $session;
    }

    // Loads one order by id or throws a business error. //
    private function requireOrder(int $orderId): Order
    {
        $order = $this->orderRepository->findOrderById($orderId);

        if ($order === null) {
            throw new NotFoundException('Order not found.');
        }

        return $order;
    }

    // Loads one festival pass by id or throws a business error. //
    private function requireFestivalPass(int $festivalPassId): FestivalPass
    {
        $festivalPasses = $this->festivalPassRepository->findByIds([$festivalPassId]);
        $festivalPass = $festivalPasses[$festivalPassId] ?? null;

        if ($festivalPass === null) {
            throw new NotFoundException('Festival pass not found.');
        }

        return $festivalPass;
    }

    // Loads one event by id or throws a business error. //
    private function requireEvent(int $eventId): Event
    {
        $event = $this->eventRepository->findEventById($eventId);

        if ($event === null) {
            throw new NotFoundException('Event not found.');
        }

        return $event;
    }

    // Loads one order item from the current cart or throws a business error. //
    private function requireOrderItem(int $orderId, int $orderItemId): OrderItem
    {
        $orderItem = $this->orderItemRepository->findOrderItemById($orderItemId);

        if ($orderItem === null || $orderItem->orderId !== $orderId) {
            throw new NotFoundException('Cart item not found.');
        }

        return $orderItem;
    }

    // Normalizes one requested quantity and rejects invalid values. //
    private function normalizeQuantity(int $quantity): int
    {
        if ($quantity <= 0) {
            throw new ValidationException('Quantity must be at least 1.');
        }

        return $quantity;
    }

    // Runs one cart write operation inside a DB transaction. //
    private function runInTransaction(callable $callback): void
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

    // Ensures that the user is logged in before cart access. //
    private function assertLoggedIn(int $userId): void
    {
        if ($userId <= 0) {
            throw new UnauthorizedException('Please log in to manage your cart.');
        }
    }
}


