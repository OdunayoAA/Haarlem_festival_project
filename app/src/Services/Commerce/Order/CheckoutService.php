<?php

namespace App\Services\Commerce\Order;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\UnauthorizedException;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\CheckoutOrder;
use App\Models\Commerce\Order\OrderTicketReference;
use App\Models\Commerce\Order\UserOrderDetail;
use App\Models\Database\Commerce\OrderItem;
use App\Models\Database\Commerce\Payment;
use App\Models\Database\User\User;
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

final class CheckoutService implements ICheckoutService
{
    // Builds the default checkout service dependencies. //
    public static function createWithDefaultDependencies(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new PaymentRepository(),
            new TicketRecordRepository(),
            new UserRepository(),
            PurchasedItemReader::createWithDefaultDependencies(),
        );
    }

    // Stores the shared checkout dependencies. //
    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IPaymentRepository $paymentRepository,
        private ITicketRecordRepository $ticketRecordRepository,
        private IUserRepository $userRepository,
        private PurchasedItemReader $purchasedItemReader,
    ) {}

    // Loads the current checkout summary from the active cart. //
    public function getCheckout(int $userId): CheckoutOrder
    {
        $this->assertLoggedIn($userId);
        $user = $this->requireUser($userId);
        $order = $this->requireActiveCart($userId);
        $orderItems = $this->requireOrderItems($order->id ?? 0);

        return new CheckoutOrder(
            orderId: $order->id ?? 0,
            customerName: $user->name,
            customerEmail: $user->email,
            customerPhone: (string) ($user->phone ?? ''),
            customerAddress: (string) ($user->address ?? ''),
            lines: $this->purchasedItemReader->mapOrderItemsToPurchasedItems($orderItems),
            itemCount: $this->countOrderItemQuantities($orderItems),
            totalAmount: $order->totalAmount,
        );
    }

    // Loads one user-owned placed order with payment info and tickets. //
    public function getOrderDetail(int $userId, int $orderId): UserOrderDetail
    {
        $this->assertLoggedIn($userId);
        $order = $this->requireOwnedPlacedOrder($userId, $orderId);
        $orderItems = $this->orderItemRepository->findOrderItemsByOrderId($orderId);
        $latestPayment = $this->paymentRepository->findLatestByOrderId($orderId);
        $firstPayment = $this->paymentRepository->findFirstByOrderId($orderId);

        return new UserOrderDetail(
            orderId: $order->id ?? 0,
            status: $order->status,
            createdAt: (string) ($order->createdAt ?? ''),
            totalAmount: $order->totalAmount,
            lines: $this->purchasedItemReader->mapOrderItemsToPurchasedItems($orderItems),
            paymentMethod: $latestPayment?->paymentMethod,
            paymentStatus: $latestPayment?->status,
            paymentDueAt: $this->paymentDueAt($order, $firstPayment),
            canRetryPayment: $this->canRetryPayment($order, $latestPayment, $firstPayment),
            tickets: $this->ticketReferences($orderItems),
        );
    }

    // Builds the generated ticket references for the order detail page. //
    private function ticketReferences(array $orderItems): array
    {
        $references = [];
        $ticketsByOrderItemId = $this->ticketRecordRepository->findByOrderItemIdsGrouped($this->orderItemIds($orderItems));

        foreach ($orderItems as $orderItem) {
            foreach ($ticketsByOrderItemId[$orderItem->id ?? 0] ?? [] as $ticket) {
                $references[] = new OrderTicketReference($ticket->ticketCode, $ticket->status);
            }
        }

        return $references;
    }

    // Loads the current editable cart for checkout. //
    private function requireActiveCart(int $userId): Order
    {
        $order = $this->orderRepository->findActiveCartByUserId($userId);

        if ($order === null) {
            throw new ConflictException('Your cart is empty.');
        }

        return $order;
    }

    // Loads one placed order and ensures it belongs to the logged-in user. //
    private function requireOwnedPlacedOrder(int $userId, int $orderId): Order
    {
        $order = $this->requireOrder($orderId);

        if ($order->userId !== $userId || $order->status === 'cart') {
            throw new NotFoundException('Order not found.');
        }

        return $order;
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

    // Loads one user by id or throws a business error. //
    private function requireUser(int $userId): User
    {
        $user = $this->userRepository->findUserById($userId);

        if ($user === null) {
            throw new NotFoundException('User not found.');
        }

        return $user;
    }

    // Loads the stored order items and ensures checkout is not empty. //
    private function requireOrderItems(int $orderId): array
    {
        $orderItems = $this->orderItemRepository->findOrderItemsByOrderId($orderId);

        if ($orderItems === []) {
            throw new ConflictException('Your cart is empty.');
        }

        return $orderItems;
    }

    // Tells the UI whether the order can still be retried inside the payment window. //
    private function canRetryPayment(Order $order, ?Payment $latestPayment, ?Payment $firstPayment): bool
    {
        if ($order->status !== 'pending' || $latestPayment === null || $latestPayment->status === 'successful') {
            return false;
        }

        $paymentDueAt = $this->paymentDueAt($order, $firstPayment);
        return $paymentDueAt !== null && new \DateTimeImmutable($paymentDueAt) > new \DateTimeImmutable();
    }

    // Builds the payment deadline from the first payment attempt. //
    private function paymentDueAt(Order $order, ?Payment $firstPayment): ?string
    {
        if ($order->status !== 'pending' || $firstPayment === null) {
            return null;
        }

        return (new \DateTimeImmutable((string) $firstPayment->createdAt))->modify('+24 hours')->format('Y-m-d H:i:s');
    }

    // Collects the current order-item ids. //
    private function orderItemIds(array $orderItems): array
    {
        return array_values(array_filter(array_map(static fn(OrderItem $orderItem): ?int => $orderItem->id, $orderItems)));
    }

    // Counts the total visible quantity for one order summary. //
    private function countOrderItemQuantities(array $orderItems): int
    {
        return array_sum(array_map(static fn(OrderItem $orderItem): int => $orderItem->quantity, $orderItems));
    }

    // Ensures that the user is logged in before checkout access. //
    private function assertLoggedIn(int $userId): void
    {
        if ($userId <= 0) {
            throw new UnauthorizedException('Please log in to continue to checkout.');
        }
    }
}

