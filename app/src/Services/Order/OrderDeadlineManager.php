<?php

namespace App\Services\Order;

use App\Framework\Database;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;

final class OrderDeadlineManager implements IOrderDeadlineManager
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new TicketRepository(),
            new SessionRepository(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private ITicketRepository $ticketRepository,
        private ISessionRepository $sessionRepository,
    ) {}

    /**
     * Cancels unpaid pending orders older than 24 hours and restores their session seats.
     * Uses no mapper dependencies.
     */
    public function releaseExpiredPendingReservations(): void
    {
        $cutoff = (new \DateTimeImmutable('-24 hours'))->format('Y-m-d H:i:s');

        foreach ($this->orderRepository->findExpiredPendingOrders($cutoff) as $order) {
            $this->transaction(function () use ($order): void {
                $freshOrder = $this->orderRepository->findById($order->id ?? 0);

                if ($freshOrder === null || $freshOrder->status !== 'pending') {
                    return;
                }

                $this->restoreSeats($freshOrder->id ?? 0);
                $this->orderRepository->update(new Order(
                    id: $freshOrder->id,
                    userId: $freshOrder->userId,
                    totalAmount: $freshOrder->totalAmount,
                    status: 'cancelled',
                    createdAt: $freshOrder->createdAt,
                ));
            });
        }
    }

    /**
     * Restores the reserved seats for one cancelled unpaid order.
     * Uses no mapper dependencies.
     */
    private function restoreSeats(int $orderId): void
    {
        $orderItems = $this->orderItemRepository->findByOrderId($orderId);
        $ticketPricesById = $this->ticketRepository->findByIds($this->ticketPriceIds($orderItems));
        $sessionQuantities = $this->sessionRestoreQuantities($orderItems, $ticketPricesById);
        $sessionsById = $this->sessionRepository->findByIds(array_keys($sessionQuantities));

        foreach ($sessionQuantities as $sessionId => $quantity) {
            $session = $sessionsById[$sessionId] ?? null;

            if (!$session instanceof Session) {
                continue;
            }

            $restoredSeats = min($session->totalSeats, $session->availableSeats + $quantity);
            $this->sessionRepository->updateAvailableSeats($sessionId, $restoredSeats);
        }
    }

    /**
     * Collects the ticket-price ids used by one order.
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
     * Groups the seat quantities that need to be restored per session.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     * @param array<int, TicketPrice> $ticketPricesById
     * @return array<int, int>
     */
    private function sessionRestoreQuantities(array $orderItems, array $ticketPricesById): array
    {
        $quantities = [];

        foreach ($orderItems as $orderItem) {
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
     * Runs one reservation-maintenance write operation inside a DB transaction.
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