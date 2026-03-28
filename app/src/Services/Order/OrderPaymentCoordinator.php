<?php

namespace App\Services\Order;

use App\Framework\Database;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use RuntimeException;

final class OrderPaymentCoordinator
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new PaymentRepository(),
            new TicketRepository(),
            new SessionRepository(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IPaymentRepository $paymentRepository,
        private ITicketRepository $ticketRepository,
        private ISessionRepository $sessionRepository,
    ) {}

    /**
     * Converts the user's active cart into a placed pending-payment order and creates the first payment attempt.
     * Uses no mapper dependencies.
     */
    public function placeActiveCart(int $userId, string $paymentMethod): Order
    {
        $order = $this->requireActiveCart($userId);
        $orderId = $order->id ?? 0;

        $this->transaction(function () use ($orderId, $paymentMethod): void {
            $freshOrder = $this->requireOrder($orderId);
            $orderItems = $this->requireOrderItems($orderId);
            $this->reserveSeats($orderItems);
            $this->orderRepository->touchCreatedAt($orderId);
            $this->paymentRepository->create(new Payment(
                orderId: $orderId,
                paymentMethod: $paymentMethod,
                amount: $freshOrder->totalAmount,
                status: 'pending',
            ));
        });

        return $this->requireOrder($orderId);
    }

    /**
     * Creates a new pending payment attempt for an already placed pending order inside the 24-hour window.
     * Uses no mapper dependencies.
     */
    public function startRetry(int $userId, int $orderId, string $paymentMethod): Order
    {
        $order = $this->requireOwnedPendingOrder($userId, $orderId);

        if (!$this->isRetryAllowed($order)) {
            throw new RuntimeException('This order is no longer inside the payment window.');
        }

        $this->paymentRepository->create(new Payment(
            orderId: $orderId,
            paymentMethod: $paymentMethod,
            amount: $order->totalAmount,
            status: 'pending',
        ));

        return $this->requireOrder($orderId);
    }

    /**
     * Marks the newest pending attempt as failed when the customer cancels out of the payment page.
     * Uses no mapper dependencies.
     */
    public function markLatestAttemptFailed(int $userId, int $orderId): void
    {
        $order = $this->requireOwnedPendingOrder($userId, $orderId);
        $latestPayment = $this->paymentRepository->findLatestByOrderId($orderId);

        if ($latestPayment === null || $latestPayment->status !== 'pending') {
            return;
        }

        $this->paymentRepository->update(new Payment(
            id: $latestPayment->id,
            orderId: $latestPayment->orderId,
            paymentMethod: $latestPayment->paymentMethod,
            amount: $latestPayment->amount,
            status: 'failed',
            createdAt: $latestPayment->createdAt,
        ));
    }

    /**
     * Reserves the current available seats for the ticket lines in one placed order.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     */
    private function reserveSeats(array $orderItems): void
    {
        $ticketPricesById = $this->ticketRepository->findByIds($this->ticketPriceIds($orderItems));
        $sessionQuantities = $this->sessionQuantities($orderItems, $ticketPricesById);
        $sessionsById = $this->sessionRepository->findByIds(array_keys($sessionQuantities));

        foreach ($sessionQuantities as $sessionId => $quantity) {
            $session = $sessionsById[$sessionId] ?? null;

            if (!$session instanceof Session) {
                throw new RuntimeException('Session not found during checkout.');
            }

            $this->assertReservableSeats($session, $quantity);
        }

        foreach ($sessionQuantities as $sessionId => $quantity) {
            $session = $sessionsById[$sessionId];
            $this->sessionRepository->updateAvailableSeats($sessionId, $session->availableSeats - $quantity);
        }
    }

    /**
     * Loads the current active cart order or throws a business error.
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
     * Loads one pending order that belongs to the current user.
     * Uses no mapper dependencies.
     */
    private function requireOwnedPendingOrder(int $userId, int $orderId): Order
    {
        $order = $this->requireOrder($orderId);

        if ($order->userId !== $userId || $order->status !== 'pending') {
            throw new RuntimeException('Order not found.');
        }

        return $order;
    }

    /**
     * Loads the stored order items and rejects payment start on an empty order.
     * Uses no mapper dependencies.
     *
     * @return OrderItem[]
     */
    private function requireOrderItems(int $orderId): array
    {
        $orderItems = $this->orderItemRepository->findByOrderId($orderId);

        if ($orderItems === []) {
            throw new RuntimeException('Your cart is empty.');
        }

        return $orderItems;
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
     * Tells the payment flow whether the order can still start another payment attempt.
     * Uses no mapper dependencies.
     */
    private function isRetryAllowed(Order $order): bool
    {
        $latestPayment = $this->paymentRepository->findLatestByOrderId($order->id ?? 0);

        if ($latestPayment === null || $latestPayment->status === 'successful') {
            return false;
        }

        return (new \DateTimeImmutable((string) $order->createdAt))->modify('+24 hours') > new \DateTimeImmutable();
    }

    /**
     * Enforces the session availability and the 90 percent per-order cap during placement.
     * Uses no mapper dependencies.
     */
    private function assertReservableSeats(Session $session, int $quantity): void
    {
        $cap = max(1, (int) floor($session->totalSeats * 0.9));
        $allowedQuantity = min($session->availableSeats, $cap);

        if ($quantity > $allowedQuantity) {
            throw new RuntimeException('One of the selected sessions no longer has enough available seats.');
        }
    }

    /**
     * Collects the ticket quantities that should reserve seats per session.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     * @param array<int, TicketPrice> $ticketPricesById
     * @return array<int, int>
     */
    private function sessionQuantities(array $orderItems, array $ticketPricesById): array
    {
        $quantities = [];

        foreach ($orderItems as $orderItem) {
            // Reservation fee lines already reserve seats when added to the cart.
            if ($orderItem->reservationDate !== null) {
                continue;
            }

            if ($orderItem->ticketPriceId === null) {
                continue;
            }

            $ticketPrice = $ticketPricesById[$orderItem->ticketPriceId] ?? null;

            if (!$ticketPrice instanceof TicketPrice) {
                continue;
            }

            $sessionId = $ticketPrice->sessionId;
            $quantities[$sessionId] = ($quantities[$sessionId] ?? 0) + $orderItem->quantity;
        }

        return $quantities;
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
     * Runs one placement write operation inside a DB transaction.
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
}
