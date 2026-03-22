<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\Order\CheckoutOrder;
use App\Models\Order\OrderPlacementResult;
use App\Models\Order\OrderTicketReference;
use App\Models\Order\UserOrderDetail;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User\User;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\TicketRecord\ITicketRecordRepository;
use App\Repositories\TicketRecord\TicketRecordRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use App\Services\Mail\IMailService;
use App\Services\Mail\MailService;
use RuntimeException;

final class CheckoutService implements ICheckoutService
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new PaymentRepository(),
            new TicketRecordRepository(),
            new UserRepository(),
            MailService::createDefault(),
            OrderLineReader::createDefault(),
            OrderDeadlineManager::createDefault(),
            OrderPaymentCoordinator::createDefault(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IPaymentRepository $paymentRepository,
        private ITicketRecordRepository $ticketRecordRepository,
        private IUserRepository $userRepository,
        private IMailService $mailService,
        private OrderLineReader $orderLineReader,
        private OrderDeadlineManager $orderDeadlineManager,
        private OrderPaymentCoordinator $orderPaymentCoordinator,
    ) {}

    /**
     * Loads the current checkout summary from the active cart order.
     * Uses OrderLineReader.
     */
    public function getCheckout(int $userId): CheckoutOrder
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $user = $this->requireUser($userId);
        $order = $this->requireActiveCart($userId);
        $orderItems = $this->requireOrderItems($order->id ?? 0);

        return new CheckoutOrder(
            orderId: $order->id ?? 0,
            customerName: $user->name,
            customerEmail: $user->email,
            customerPhone: (string) ($user->phone ?? ''),
            customerAddress: (string) ($user->address ?? ''),
            lines: $this->orderLineReader->map($orderItems),
            itemCount: $this->itemCount($orderItems),
            totalAmount: $order->totalAmount,
        );
    }

    /**
     * Places the active cart as a pending-payment order and starts the 24-hour payment window.
     * Uses no mapper dependencies.
     */
    public function placeOrderForLaterPayment(int $userId): OrderPlacementResult
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $user = $this->requireUser($userId);
        $placedOrder = $this->orderPaymentCoordinator->placeActiveCart($userId, 'pay_later');

        return new OrderPlacementResult(
            orderId: $placedOrder->id ?? 0,
            emailSent: $this->sendPendingOrderEmail($user, $placedOrder),
        );
    }

    /**
     * Loads one user-owned order detail with payment information, generated tickets, and the payment deadline.
     * Uses OrderLineReader.
     */
    public function getOrderDetail(int $userId, int $orderId): UserOrderDetail
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->requireOwnedOrder($userId, $orderId);
        $latestPayment = $this->paymentRepository->findLatestByOrderId($orderId);
        $orderItems = $this->orderItemRepository->findByOrderId($orderId);

        return new UserOrderDetail(
            orderId: $order->id ?? 0,
            status: $order->status,
            createdAt: (string) ($order->createdAt ?? ''),
            totalAmount: $order->totalAmount,
            lines: $this->orderLineReader->map($orderItems),
            paymentMethod: $latestPayment?->paymentMethod,
            paymentStatus: $latestPayment?->status,
            paymentDueAt: $this->paymentDueAt($order, $latestPayment),
            canRetryPayment: $this->canRetryPayment($order, $latestPayment),
            tickets: $this->ticketReferences($orderItems),
        );
    }

    /**
     * Builds the generated ticket references for the order detail page.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     * @return OrderTicketReference[]
     */
    private function ticketReferences(array $orderItems): array
    {
        $references = [];
        $ticketsByOrderItemId = $this->ticketRecordRepository->findByOrderItemIdsGrouped($this->orderItemIds($orderItems));

        foreach ($orderItems as $orderItem) {
            foreach ($ticketsByOrderItemId[$orderItem->id ?? 0] ?? [] as $ticket) {
                $references[] = new OrderTicketReference(
                    ticketCode: $ticket->ticketCode,
                    status: $ticket->status,
                );
            }
        }

        return $references;
    }

    /**
     * Loads the current editable cart order for checkout.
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
     * Loads one order and ensures that it belongs to the logged-in user.
     * Uses no mapper dependencies.
     */
    private function requireOwnedOrder(int $userId, int $orderId): Order
    {
        $order = $this->requireOrder($orderId);

        if ($order->userId !== $userId) {
            throw new RuntimeException('Order not found.');
        }

        return $order;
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
     * Loads one user by id or throws a business error.
     * Uses no mapper dependencies.
     */
    private function requireUser(int $userId): User
    {
        $user = $this->userRepository->find($userId);

        if ($user === null) {
            throw new RuntimeException('User not found.');
        }

        return $user;
    }

    /**
     * Loads the stored order items and ensures checkout cannot continue with an empty order.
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
     * Sends the pending-payment order email without rolling back the stored order when SMTP fails.
     * Uses no mapper dependencies.
     */
    private function sendPendingOrderEmail(User $user, Order $order): bool
    {
        try {
            $this->mailService->sendPendingOrderConfirmation(
                toEmail: $user->email,
                name: $user->name,
                orderId: (string) ($order->id ?? 0),
                totalAmount: $this->formatMoney($order->totalAmount),
                paymentDueAt: $this->paymentDueAt($order, $this->paymentRepository->findLatestByOrderId($order->id ?? 0)) ?? '',
                manageLink: '/orders/' . ($order->id ?? 0),
            );

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Tells the UI whether the order can still be paid inside the 24-hour window.
     * Uses no mapper dependencies.
     */
    private function canRetryPayment(Order $order, ?Payment $latestPayment): bool
    {
        if ($order->status !== 'pending' || $latestPayment === null || $latestPayment->status === 'successful') {
            return false;
        }

        $paymentDueAt = $this->paymentDueAt($order, $latestPayment);
        return $paymentDueAt !== null && new \DateTimeImmutable($paymentDueAt) > new \DateTimeImmutable();
    }

    /**
     * Builds the payment deadline timestamp from the placed-order timestamp.
     * Uses no mapper dependencies.
     */
    private function paymentDueAt(Order $order, ?Payment $latestPayment): ?string
    {
        if ($order->status !== 'pending' || $latestPayment === null) {
            return null;
        }

        return (new \DateTimeImmutable((string) $order->createdAt))
            ->modify('+24 hours')
            ->format('Y-m-d H:i:s');
    }

    /**
     * Collects the current order-item ids.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     * @return int[]
     */
    private function orderItemIds(array $orderItems): array
    {
        return array_values(array_filter(array_map(
            static fn(OrderItem $orderItem): ?int => $orderItem->id,
            $orderItems
        )));
    }

    /**
     * Counts the total visible quantity for one order summary.
     * Uses no mapper dependencies.
     *
     * @param OrderItem[] $orderItems
     */
    private function itemCount(array $orderItems): int
    {
        return array_sum(array_map(static fn(OrderItem $orderItem): int => $orderItem->quantity, $orderItems));
    }

    /**
     * Formats one money value for email and order summaries.
     * Uses no mapper dependencies.
     */
    private function formatMoney(float $amount): string
    {
        return 'EUR ' . number_format($amount, 2);
    }

    /**
     * Ensures that the user is logged in before checkout access.
     * Uses no mapper dependencies.
     */
    private function assertLoggedIn(int $userId): void
    {
        if ($userId <= 0) {
            throw new RuntimeException('Please log in to continue to checkout.');
        }
    }
}