<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\Order\AdminOrderDetail;
use App\Models\Order\AdminOrderSummary;
use App\Models\OrderItem;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use RuntimeException;

final class AdminOrderService implements IAdminOrderService
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new UserRepository(),
            new PaymentRepository(),
            OrderLineReader::createDefault(),
            OrderDeadlineManager::createDefault(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IUserRepository $userRepository,
        private IPaymentRepository $paymentRepository,
        private OrderLineReader $orderLineReader,
        private OrderDeadlineManager $orderDeadlineManager,
    ) {}

    /**
     * Loads the admin order library summary from the shared order pipeline.
     * Uses no mapper dependencies.
     *
     * @return AdminOrderSummary[]
     */
    public function getOrders(): array
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $orders = $this->orderRepository->findAll();

        if ($orders === []) {
            return [];
        }

        $usersById = $this->userRepository->findByIds(array_map(static fn(Order $order): int => $order->userId, $orders));
        $itemsByOrderId = $this->orderItemRepository->findByOrderIdsGrouped(array_map(static fn(Order $order): int => $order->id ?? 0, $orders));
        $summaries = [];

        foreach ($orders as $order) {
            $user = $usersById[$order->userId] ?? null;
            $itemCount = array_sum(array_map(static fn(OrderItem $orderItem): int => $orderItem->quantity, $itemsByOrderId[$order->id ?? 0] ?? []));
            $summaries[] = new AdminOrderSummary(
                orderId: $order->id ?? 0,
                userId: $order->userId,
                userName: (string) ($user?->name ?? 'Unknown user'),
                userEmail: (string) ($user?->email ?? ''),
                status: $order->status,
                createdAt: (string) ($order->createdAt ?? ''),
                totalAmount: $order->totalAmount,
                itemCount: $itemCount,
            );
        }

        return $summaries;
    }

    /**
     * Loads the full admin order detail with readable lines and payment attempts.
     * Uses OrderLineReader.
     */
    public function getOrderDetail(int $orderId): AdminOrderDetail
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->requireOrder($orderId);
        $user = $this->userRepository->find($order->userId);
        $orderItems = $this->orderItemRepository->findByOrderId($orderId);
        $summary = new AdminOrderSummary(
            orderId: $order->id ?? 0,
            userId: $order->userId,
            userName: (string) ($user?->name ?? 'Unknown user'),
            userEmail: (string) ($user?->email ?? ''),
            status: $order->status,
            createdAt: (string) ($order->createdAt ?? ''),
            totalAmount: $order->totalAmount,
            itemCount: array_sum(array_map(static fn(OrderItem $orderItem): int => $orderItem->quantity, $orderItems)),
        );

        return new AdminOrderDetail(
            summary: $summary,
            lines: $this->orderLineReader->map($orderItems),
            payments: $this->paymentRepository->findByOrderId($orderId),
        );
    }

    /**
     * Exports the current admin order library into CSV text.
     * Uses no mapper dependencies.
     */
    public function exportOrdersCsv(): string
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Order ID', 'User', 'Email', 'Status', 'Created At', 'Items', 'Total Amount']);

        foreach ($this->getOrders() as $order) {
            fputcsv($handle, [
                $order->orderId,
                $order->userName,
                $order->userEmail,
                $order->status,
                $order->createdAt,
                $order->itemCount,
                number_format($order->totalAmount, 2, '.', ''),
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle) ?: '';
        fclose($handle);

        return $csv;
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
}