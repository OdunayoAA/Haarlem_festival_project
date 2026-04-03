<?php

namespace App\Services\Order;

use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use RuntimeException;
use Stripe\Checkout\Session as StripeCheckoutSession;
use Stripe\Stripe;

final class SimpleStripePaymentService implements ISimpleStripePaymentService
{
    public static function createDefault(): self
    {
        return new self(
            new OrderItemRepository(),
            new UserRepository(),
            OrderLineReader::createDefault(),
            OrderPaymentCoordinator::createDefault(),
        );
    }

    public function __construct(
        private IOrderItemRepository $orderItemRepository,
        private IUserRepository $userRepository,
        private IOrderLineReader $orderLineReader,
        private IOrderPaymentCoordinator $orderPaymentCoordinator,
    ) {}

    // Start a Stripe Checkout session for a new cart payment or a retry.
    public function startPayment(int $userId, ?int $orderId, string $baseUrl): string
    {
        $order = $orderId === null
            ? $this->orderPaymentCoordinator->placeActiveCart($userId, 'stripe_checkout')
            : $this->orderPaymentCoordinator->startRetry($userId, $orderId, 'stripe_checkout');

        $secretKey = trim((string) getenv('STRIPE_SECRET_KEY'));
        if ($secretKey === '') {
            throw new RuntimeException('Stripe is not configured. Set STRIPE_SECRET_KEY.');
        }

        $user = $this->userRepository->find($userId);
        if ($user === null) {
            throw new RuntimeException('User not found.');
        }

        $lines = $this->orderLineReader->map($this->orderItemRepository->findByOrderId($order->id ?? 0));
        if ($lines === []) {
            throw new RuntimeException('Your cart is empty.');
        }

        $lineItems = [];
        foreach ($lines as $line) {
            if ($line->unitPrice <= 0.0) {
                throw new RuntimeException('Free tickets cannot be purchased through checkout.');
            }
            $lineItems[] = [
                'quantity' => max(1, $line->quantity),
                'price_data' => [
                    'currency' => 'eur',
                    'unit_amount' => (int) round($line->unitPrice * 100),
                    'product_data' => [
                        'name' => $line->lineTitle . ' – ' . $line->eventTitle,
                        'description' => $line->lineSubtitle,
                    ],
                ],
            ];
        }

        Stripe::setApiKey($secretKey);

        $successUrl = rtrim($baseUrl, '/') . '/payments/success?order_id=' . ($order->id ?? 0) . '&session_id={CHECKOUT_SESSION_ID}';
        $cancelUrl  = rtrim($baseUrl, '/') . '/payments/cancel?order_id=' . ($order->id ?? 0);

        $session = StripeCheckoutSession::create([
            'mode'                 => 'payment',
            'success_url'          => $successUrl,
            'cancel_url'           => $cancelUrl,
            'customer_email'       => $user->email,
            'payment_method_types' => ['card', 'ideal'],
            'line_items'           => $lineItems,
            'metadata'             => ['order_id' => (string) ($order->id ?? 0)],
        ]);

        return $session->url;
    }
}
