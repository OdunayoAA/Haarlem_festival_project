<?php

namespace App\Services\Order;

use App\Framework\Database;
use App\Models\Order;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;

final class OrderDeadlineManager implements IOrderDeadlineManager
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new SessionRepository(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private ISessionRepository $sessionRepository,
    ) {}

    /**
     * Cancels unpaid pending orders older than 24 hours and restores their session seats.
     */
    public function releaseExpiredPendingReservations(): void
    {
        $cutoff = (new \DateTimeImmutable('-24 hours'))->format('Y-m-d H:i:s');

        foreach ($this->orderRepository->findExpiredPendingOrders($cutoff) as $order) {
            $this->transaction(function () use ($order): void {
                $fresh = $this->orderRepository->findById($order->id ?? 0);

                if ($fresh === null || $fresh->status !== 'pending') {
                    return;
                }

                // Collect session IDs before cancelling so we can reconcile after.
                $sessionIds = array_unique(array_filter(array_map(
                    static fn($item) => $item->sessionId,
                    $this->orderItemRepository->findByOrderId($fresh->id ?? 0)
                )));

                $this->orderRepository->update(new Order(
                    id: $fresh->id,
                    userId: $fresh->userId,
                    totalAmount: $fresh->totalAmount,
                    status: 'cancelled',
                    createdAt: $fresh->createdAt,
                ));

                // Reconcile AFTER status update so the SQL excludes this order.
                foreach ($sessionIds as $sessionId) {
                    $this->sessionRepository->reconcileAvailableSeats($sessionId);
                }
            });
        }
    }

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
