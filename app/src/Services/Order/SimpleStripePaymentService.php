<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\User\User;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use RuntimeException;
use Stripe\Checkout\Session as StripeCheckoutSession;
use Stripe\Stripe;

/**
 * Minimal Stripe Checkout wrapper used by the start/retry payment buttons.
 * Keeps metadata for the existing success/webhook flows.
 */
final class SimpleStripePaymentService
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
        private OrderLineReader $orderLineReader,
        private OrderPaymentCoordinator $orderPaymentCoordinator,
    ) {}

    /**
     * Starts payment from the active cart (Pay Now).
     */
    public function startFromCart(int $userId, string $baseUrl): string
    {
        $order = $this->orderPaymentCoordinator->placeActiveCart($userId, 'stripe_checkout');
        return $this->createCheckoutSession($userId, $order, $baseUrl);
    }

    /**
     * Starts payment retry for an existing pending order.
     */
    public function startRetry(int $userId, int $orderId, string $baseUrl): string
    {
        $order = $this->orderPaymentCoordinator->startRetry($userId, $orderId, 'stripe_checkout');
        return $this->createCheckoutSession($userId, $order, $baseUrl);
    }

    private function createCheckoutSession(int $userId, Order $order, string $baseUrl): string
    {
        $secretKey = trim((string) getenv('STRIPE_SECRET_KEY'));
        if ($secretKey === '') {
            throw new RuntimeException('Stripe is not configured. Set STRIPE_SECRET_KEY.');
        }

        // Ensure Stripe SDK is loaded even if caller didn't include Composer autoload.
        if (!class_exists(Stripe::class)) {
            $paths = [
                '/app/vendor/autoload.php',                       // common container path
                '/vendor/autoload.php',                           // host root fallback
                __DIR__ . '/../../../../vendor/autoload.php',     // repo root from app/src/Services/Order
                __DIR__ . '/../../../vendor/autoload.php',        // app/src/vendor (unlikely but cheap)
                dirname(__DIR__, 3) . '/vendor/autoload.php',     // fallback
                dirname(__DIR__, 4) . '/vendor/autoload.php',     // fallback
            ];

            foreach ($paths as $path) {
                if (is_file($path)) {
                    require_once $path;
                    if (class_exists(Stripe::class)) {
                        break;
                    }
                }
            }
        }

        if (!class_exists(Stripe::class)) {
            throw new RuntimeException('Stripe SDK not available. Composer autoload not found.');
        }

        $user = $this->requireUser($userId);
        $lines = $this->orderLineReader->map($this->orderItemRepository->findByOrderId($order->id ?? 0));

        if ($lines === []) {
            throw new RuntimeException('Your cart is empty.');
        }

        $lineItems = [];
        foreach ($lines as $line) {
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
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'customer_email' => $user->email,
            'payment_method_types' => ['card', 'ideal'],
            'line_items' => $lineItems,
            'metadata' => [
                'order_id' => (string) ($order->id ?? 0),
            ],
        ]);

        return $session->url;
    }

    private function requireUser(int $userId): User
    {
        $user = $this->userRepository->find($userId);
        if ($user === null) {
            throw new RuntimeException('User not found.');
        }
        return $user;
    }
}
