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

    /**
     * One shared builder used by both new and retry flows.
     */
    private function createCheckoutSession(int $userId, Order $order, string $baseUrl): string
    {
        $secretKey = trim((string) getenv('STRIPE_SECRET_KEY'));
        if ($secretKey === '') {
            throw new RuntimeException('Stripe is not configured. Set STRIPE_SECRET_KEY.');
        }

        $this->ensureStripeSdkLoaded();

        $user = $this->requireUser($userId);
        $lines = $this->orderLineReader->map($this->orderItemRepository->findByOrderId($order->id ?? 0));

        if ($lines === []) {
            throw new RuntimeException('Your cart is empty.');
        }

        $lineItems = $this->buildLineItems($lines);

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

    /**
     * Loads Stripe SDK via common autoload paths.
     */
    private function ensureStripeSdkLoaded(): void
    {
        if (class_exists(Stripe::class)) {
            return;
        }

        $paths = [
            '/app/vendor/autoload.php',                   // inside container
            '/vendor/autoload.php',                       // host root
            dirname(__DIR__, 3) . '/vendor/autoload.php', // repo root
            dirname(__DIR__, 2) . '/vendor/autoload.php', // app/src/vendor
        ];

        foreach ($paths as $path) {
            if (is_file($path)) {
                require_once $path;
                if (class_exists(Stripe::class)) {
                    return;
                }
            }
        }

        throw new RuntimeException('Stripe SDK not available. Composer autoload not found.');
    }

    /**
     * Map order lines to Stripe Checkout line_items payload.
     *
     * @param array<int,\App\Services\Order\OrderLine> $lines
     * @return array<int,array<string,mixed>>
     */
    private function buildLineItems(array $lines): array
    {
        $items = [];
        foreach ($lines as $line) {
            if ($line->unitPrice <= 0.0) {
                throw new RuntimeException('Free tickets cannot be purchased through checkout.');
            }

            $items[] = [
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
        return $items;
    }
}
