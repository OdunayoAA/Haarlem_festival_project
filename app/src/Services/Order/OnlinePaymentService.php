<?php

namespace App\Services\Order;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\UnauthorizedException;
use App\Exceptions\ValidationException;
use App\Models\Order;
use App\Models\Order\PaymentCompletionResult;
use App\Models\Order\PaymentRedirect;
use App\Models\Order\StripeCheckoutSessionData;
use App\Models\User\User;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;

final class OnlinePaymentService implements IOnlinePaymentService
{
    public static function createDefault(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new UserRepository(),
            new StripeApiClient(),
            new StripeWebhookVerifier(),
            OrderLineReader::createDefault(),
            OrderDeadlineManager::createDefault(),
            OrderPaymentCoordinator::createDefault(),
            OrderFulfillmentService::createDefault(),
        );
    }

    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IUserRepository $userRepository,
        private IStripeApiClient $stripeApiClient,
        private IStripeWebhookVerifier $stripeWebhookVerifier,
        private IOrderLineReader $orderLineReader,
        private IOrderDeadlineManager $orderDeadlineManager,
        private IOrderPaymentCoordinator $orderPaymentCoordinator,
        private IOrderFulfillmentService $orderFulfillmentService,
    ) {}

    /**
     * Places the active cart as a Stripe-backed pending order and returns the hosted payment URL.
     * Uses OrderLineReader.
     */
    public function startPaymentFromCart(int $userId): PaymentRedirect
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->orderPaymentCoordinator->placeActiveCart($userId, 'stripe_checkout');
        return $this->buildPaymentRedirect($this->requireUser($userId), $order);
    }

    /**
     * Starts another Stripe payment attempt for an existing pending order within the payment window.
     * Uses OrderLineReader.
     */
    public function startPaymentForOrder(int $userId, int $orderId): PaymentRedirect
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->orderPaymentCoordinator->startRetry($userId, $orderId, 'stripe_checkout');
        return $this->buildPaymentRedirect($this->requireUser($userId), $order);
    }

    /**
     * Verifies the returned Stripe Checkout Session and completes the order when Stripe reports a paid session.
     * Uses no mapper dependencies.
     */
    public function handleSuccessReturn(int $userId, int $orderId, string $sessionId): PaymentCompletionResult
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $order = $this->requireOwnedOrder($userId, $orderId);
        $session = $this->stripeApiClient->retrieveCheckoutSession(trim($sessionId));
        $this->assertPaidSession($session, $orderId);

        return $this->orderFulfillmentService->completeOrderPayment($order->id ?? 0, 'stripe_checkout');
    }

    /**
     * Marks the newest Stripe payment attempt as failed so the order can still be retried within 24 hours.
     * Uses no mapper dependencies.
     */
    public function handleCancelReturn(int $userId, int $orderId): void
    {
        $this->assertLoggedIn($userId);
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $this->orderPaymentCoordinator->markLatestAttemptFailed($userId, $orderId);
    }

    /**
     * Verifies the Stripe webhook and completes paid sessions idempotently.
     * Uses no mapper dependencies.
     */
    public function handleWebhook(string $payload, string $signatureHeader): void
    {
        $this->orderDeadlineManager->releaseExpiredPendingReservations();
        $this->stripeWebhookVerifier->verify($payload, $signatureHeader);
        $event = json_decode($payload, true);

        if (!is_array($event)) {
            throw new ValidationException('Invalid Stripe webhook payload.');
        }

        $eventType = (string) ($event['type'] ?? '');

        if (!in_array($eventType, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            return;
        }

        $sessionId = (string) ($event['data']['object']['id'] ?? '');

        if ($sessionId === '') {
            throw new ValidationException('Stripe webhook session id is missing.');
        }

        $session = $this->stripeApiClient->retrieveCheckoutSession($sessionId);

        if ($session->paymentStatus === 'paid' && $session->orderId > 0) {
            $this->orderFulfillmentService->completeOrderPayment($session->orderId, 'stripe_checkout');
        }
    }

    /**
     * Creates the Stripe Checkout Session and returns either the external redirect URL or a recoverable order page fallback.
     * Uses OrderLineReader.
     */
    private function buildPaymentRedirect(User $user, Order $order): PaymentRedirect
    {
        try {
            $session = $this->stripeApiClient->createCheckoutSession(
                order: $order,
                user: $user,
                orderLines: $this->orderLineReader->map($this->orderItemRepository->findByOrderId($order->id ?? 0)),
                successUrl: $this->successUrl($order->id ?? 0),
                cancelUrl: $this->cancelUrl($order->id ?? 0),
            );

            return new PaymentRedirect(
                orderId: $order->id ?? 0,
                checkoutUrl: $session->url,
                started: $session->url !== '',
            );
        } catch (\Throwable) {
            return new PaymentRedirect(
                orderId: $order->id ?? 0,
                checkoutUrl: '',
                started: false,
            );
        }
    }

    /**
     * Loads one order and ensures it belongs to the logged-in user.
     * Uses no mapper dependencies.
     */
    private function requireOwnedOrder(int $userId, int $orderId): Order
    {
        $order = $this->requireOrder($orderId);

        if ($order->userId !== $userId) {
            throw new NotFoundException('Order not found.');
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
            throw new NotFoundException('Order not found.');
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
            throw new NotFoundException('User not found.');
        }

        return $user;
    }

    /**
     * Verifies that the returned Stripe session belongs to the requested order and is paid.
     * Uses no mapper dependencies.
     */
    private function assertPaidSession(StripeCheckoutSessionData $session, int $orderId): void
    {
        if ($session->orderId !== $orderId) {
            throw new ConflictException('Stripe returned a payment session for a different order.');
        }

        if ($session->paymentStatus !== 'paid') {
            throw new ConflictException('Stripe has not marked this payment as paid yet.');
        }
    }

    /**
     * Builds the success return URL used when Stripe redirects back to the app.
     * Uses no mapper dependencies.
     */
    private function successUrl(int $orderId): string
    {
        return $this->baseUrl() . '/payments/success?order_id=' . $orderId . '&session_id={CHECKOUT_SESSION_ID}';
    }

    /**
     * Builds the cancel return URL used when Stripe redirects back after a cancelled payment.
     * Uses no mapper dependencies.
     */
    private function cancelUrl(int $orderId): string
    {
        return $this->baseUrl() . '/payments/cancel?order_id=' . $orderId;
    }

    /**
     * Resolves the public base URL used for Stripe return URLs.
     * Uses no mapper dependencies.
     */
    private function baseUrl(): string
    {
        $requestHost = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));

        if ($requestHost !== '') {
            $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            return ($https ? 'https' : 'http') . '://' . $requestHost;
        }

        $envUrl = trim((string) getenv('APP_URL'));
        return $envUrl !== '' ? rtrim($envUrl, '/') : 'http://localhost:8083';
    }

    /**
     * Ensures that the user is logged in before online payment access.
     * Uses no mapper dependencies.
     */
    private function assertLoggedIn(int $userId): void
    {
        if ($userId <= 0) {
            throw new UnauthorizedException('Please log in to continue to payment.');
        }
    }
}





