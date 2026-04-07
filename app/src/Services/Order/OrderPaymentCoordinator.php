<?php

namespace App\Services\Order;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\Models\Payment;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Repositories\Payment\PaymentRepository;

final class OrderPaymentCoordinator implements IOrderPaymentCoordinator
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new PaymentRepository(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IPaymentRepository $paymentRepository,
    ) {}

    // Place the active cart as a pending order and record the first payment attempt.
    public function placeActiveCart(int $userId, string $paymentMethod): Order
    {
        $order = $this->orderRepository->findActiveCartByUserId($userId);

        if ($order === null || $this->orderItemRepository->findByOrderId($order->id ?? 0) === []) {
            throw new ConflictException('Your cart is empty.');
        }

        $this->paymentRepository->create(new Payment(
            orderId:       $order->id ?? 0,
            paymentMethod: $paymentMethod,
            amount:        $order->totalAmount,
            status:        'pending',
        ));

        return $order;
    }

    // Start a retry payment for an existing pending order within the 24-hour window.
    public function startRetry(int $userId, int $orderId, string $paymentMethod): Order
    {
        $order = $this->orderRepository->findById($orderId);

        if ($order === null || $order->userId !== $userId || $order->status !== 'pending') {
            throw new NotFoundException('Order not found.');
        }

        $deadline = (new \DateTimeImmutable((string) $order->createdAt))->modify('+24 hours');
        if ($deadline < new \DateTimeImmutable()) {
            throw new ConflictException('This order is no longer inside the payment window.');
        }

        $this->paymentRepository->create(new Payment(
            orderId:       $orderId,
            paymentMethod: $paymentMethod,
            amount:        $order->totalAmount,
            status:        'pending',
        ));

        return $order;
    }

    // Mark the latest payment attempt as failed when the user cancels on Stripe.
    public function markLatestAttemptFailed(int $userId, int $orderId): void
    {
        $order = $this->orderRepository->findById($orderId);

        if ($order === null || $order->userId !== $userId || $order->status !== 'pending') {
            return;
        }

        $payment = $this->paymentRepository->findLatestByOrderId($orderId);

        if ($payment === null || $payment->status !== 'pending') {
            return;
        }

        $this->paymentRepository->update(new Payment(
            id:            $payment->id,
            orderId:       $payment->orderId,
            paymentMethod: $payment->paymentMethod,
            amount:        $payment->amount,
            status:        'failed',
            createdAt:     $payment->createdAt,
        ));
    }
}

