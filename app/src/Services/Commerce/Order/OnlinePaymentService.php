<?php

namespace App\Services\Commerce\Order;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\UnauthorizedException;
use App\Exceptions\ValidationException;
use App\Framework\Database;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\PaymentCompletionResult;
use App\Models\Commerce\Order\PaymentRedirect;
use App\Models\Commerce\Order\StripeCheckoutSessionData;
use App\Models\Database\Commerce\Payment;
use App\Models\Database\User\User;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;

final class OnlinePaymentService implements IOnlinePaymentService
{
    // Builds the default online-payment service dependencies. //
    public static function createWithDefaultDependencies(): self
    {
        return new self(
            new OrderRepository(),
            new OrderItemRepository(),
            new PaymentRepository(),
            new UserRepository(),
            new StripeApiClient(),
            new StripeWebhookVerifier(),
            PurchasedItemReader::createWithDefaultDependencies(),
            OrderFulfillmentService::createWithDefaultDependencies(),
        );
    }

    // Stores the shared online-payment dependencies. //
    public function __construct(
        private IOrderRepository $orderRepository,
        private IOrderItemRepository $orderItemRepository,
        private IPaymentRepository $paymentRepository,
        private IUserRepository $userRepository,
        private IStripeApiClient $stripeApiClient,
        private IStripeWebhookVerifier $stripeWebhookVerifier,
        private PurchasedItemReader $purchasedItemReader,
        private IOrderFulfillmentService $orderFulfillmentService,
    ) {}

    /**
     * @param int $userId The logged-in user's ID.
     * @return PaymentRedirect Checkout or order URL and order context for the redirect.
     * @throws UnauthorizedException if the user is not logged in.
     * @throws ConflictException if the cart is empty.
     */
    // Places the current cart and starts checkout or confirms zero-total reservations. //
    public function startPaymentFromCart(int $userId): PaymentRedirect
    {
        $this->assertLoggedIn($userId);
        $order = $this->placeCartForPayment($userId);
        return $this->buildPaymentRedirect($this->requireUser($userId), $order);
    }

    /**
     * @param int $userId  The logged-in user's ID.
     * @param int $orderId The ID of the pending order to retry.
     * @return PaymentRedirect Checkout or order URL and order context for the redirect.
     * @throws UnauthorizedException if the user is not logged in.
     * @throws NotFoundException if the order does not exist or is not pending.
     * @throws ConflictException if the payment window has closed.
     */
    // Starts another payment attempt or confirms one zero-total pending order. //
    public function startPaymentForOrder(int $userId, int $orderId): PaymentRedirect
    {
        $this->assertLoggedIn($userId);
        $order = $this->startRetryPayment($userId, $orderId);
        return $this->buildPaymentRedirect($this->requireUser($userId), $order);
    }

    /**
     * @param int    $userId    The logged-in user's ID.
     * @param int    $orderId   The order ID from the return URL.
     * @param string $sessionId The Stripe checkout session ID from the return URL.
     * @return PaymentCompletionResult Ticket count and email status for the success view.
     * @throws UnauthorizedException if the user is not logged in.
     * @throws NotFoundException if the order does not exist or is not owned by the user.
     * @throws ConflictException if the Stripe session is not paid or belongs to a different order.
     */
    // Completes the order when Stripe returns a paid checkout session. //
    public function handleSuccessReturn(int $userId, int $orderId, string $sessionId): PaymentCompletionResult
    {
        $this->assertLoggedIn($userId);
        $order = $this->requireOwnedOrder($userId, $orderId);
        $session = $this->stripeApiClient->retrieveCheckoutSession(trim($sessionId));
        $this->assertPaidSession($session, $orderId);
        return $this->orderFulfillmentService->completeOrderPayment($order->id ?? 0, 'stripe_checkout');
    }

    /**
     * @param int $userId  The logged-in user's ID.
     * @param int $orderId The order ID from the cancel return URL.
     * @throws UnauthorizedException if the user is not logged in.
     * @throws NotFoundException if the order does not exist or is not owned by the user.
     */
    // Marks the newest Stripe payment attempt as failed after a cancel return. //
    public function handleCancelReturn(int $userId, int $orderId): void
    {
        $this->assertLoggedIn($userId);
        $order = $this->requireOwnedOrder($userId, $orderId);

        if ($order->status !== 'pending') {
            return;
        }

        $this->markLatestPendingAttemptFailed($orderId);
    }

    /**
     * @param string $payload         The raw request body from Stripe.
     * @param string $signatureHeader The value of the Stripe-Signature HTTP header.
     * @throws ForbiddenException  if the webhook signature is invalid.
     * @throws ValidationException if the payload is malformed or the session ID is missing.
     */
    // Verifies the Stripe webhook signature and completes paid sessions idempotently. //
    public function handleWebhook(string $payload, string $signatureHeader): void
    {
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

    // Moves the current cart into the payment flow and stores the first attempt. //
    private function placeCartForPayment(int $userId): Order
    {
        return $this->runInTransaction(function () use ($userId): Order {
            $order = $this->requireCart($userId);
            $this->requireOrderItems($order->id ?? 0);
            $this->markOrderPending($order);
            $this->createPendingPayment($order->id ?? 0, $order->totalAmount);
            return $this->requireOrder($order->id ?? 0);
        });
    }

    // Stores another payment attempt for one pending order inside the retry window. //
    private function startRetryPayment(int $userId, int $orderId): Order
    {
        return $this->runInTransaction(function () use ($userId, $orderId): Order {
            $order = $this->requireOwnedOrder($userId, $orderId);

            if ($order->status !== 'pending') {
                throw new NotFoundException('Order not found.');
            }

            $deadline = $this->paymentWindowClosesAt($orderId);

            if ($deadline === null || $deadline <= new \DateTimeImmutable()) {
                throw new ConflictException('This order is no longer inside the payment window.');
            }

            $this->createPendingPayment($orderId, $order->totalAmount);
            return $order;
        });
    }

    // Creates Stripe checkout or confirms zero-total reservations immediately. //
    private function buildPaymentRedirect(User $user, Order $order): PaymentRedirect
    {
        if ($order->totalAmount <= 0.0) {
            $this->orderFulfillmentService->completeOrderPayment($order->id ?? 0, 'pay_as_you_like');
            return new PaymentRedirect($order->id ?? 0, '/orders/' . ($order->id ?? 0));
        }

        try {
            $session = $this->stripeApiClient->createCheckoutSession(
                order: $order,
                user: $user,
                purchasedItems: $this->purchasedItemReader->mapOrderItemsToPurchasedItems($this->orderItemRepository->findOrderItemsByOrderId($order->id ?? 0)),
                successUrl: $this->successUrl($order->id ?? 0),
                cancelUrl: $this->cancelUrl($order->id ?? 0),
            );

            return new PaymentRedirect($order->id ?? 0, $session->url, $session->url !== '');
        } catch (\Throwable) {
            $this->markLatestPendingAttemptFailed($order->id ?? 0);
            return new PaymentRedirect($order->id ?? 0, '', false);
        }
    }

    // Loads one editable cart and ensures it belongs to the selected user. //
    private function requireCart(int $userId): Order
    {
        $order = $this->orderRepository->findActiveCartByUserId($userId);

        if ($order === null) {
            throw new ConflictException('Your cart is empty.');
        }

        return $order;
    }

    // Loads one order and ensures it belongs to the logged-in user. //
    private function requireOwnedOrder(int $userId, int $orderId): Order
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

    /**
     * @return array<int, \App\Models\Database\Commerce\OrderItem>
     * @throws ConflictException if the cart has no items.
     */
    // Ensures that the selected order still has order items. //
    private function requireOrderItems(int $orderId): array
    {
        $orderItems = $this->orderItemRepository->findOrderItemsByOrderId($orderId);

        if ($orderItems === []) {
            throw new ConflictException('Your cart is empty.');
        }

        return $orderItems;
    }

    // Marks one cart order as pending so it becomes a placed order. //
    private function markOrderPending(Order $order): void
    {
        $this->orderRepository->updateOrder(new Order($order->id, $order->userId, $order->totalAmount, 'pending', $order->createdAt));
    }

    // Stores one pending payment attempt for the selected order. //
    private function createPendingPayment(int $orderId, float $amount): void
    {
        $this->paymentRepository->createPayment(new Payment(orderId: $orderId, paymentMethod: 'stripe_checkout', amount: $amount, status: 'pending'));
    }

    // Marks the newest pending payment attempt as failed when checkout did not finish. //
    private function markLatestPendingAttemptFailed(int $orderId): void
    {
        $payment = $this->paymentRepository->findLatestByOrderId($orderId);

        if ($payment === null || $payment->status !== 'pending') {
            return;
        }

        $this->paymentRepository->updatePayment(new Payment($payment->id, $payment->orderId, $payment->paymentMethod, $payment->amount, 'failed', $payment->createdAt));
    }

    // Builds the retry-window deadline from the first payment attempt. //
    private function paymentWindowClosesAt(int $orderId): ?\DateTimeImmutable
    {
        $payment = $this->paymentRepository->findFirstByOrderId($orderId);
        return $payment?->createdAt !== null ? (new \DateTimeImmutable($payment->createdAt))->modify('+24 hours') : null;
    }

    // Verifies that the returned Stripe session belongs to the requested order and is paid. //
    private function assertPaidSession(StripeCheckoutSessionData $session, int $orderId): void
    {
        if ($session->orderId !== $orderId) {
            throw new ConflictException('Stripe returned a payment session for a different order.');
        }

        if ($session->paymentStatus !== 'paid') {
            throw new ConflictException('Stripe has not marked this payment as paid yet.');
        }
    }

    // Builds the success return URL used when Stripe redirects back to the app. //
    private function successUrl(int $orderId): string
    {
        return $this->baseUrl() . '/payments/success?order_id=' . $orderId . '&session_id={CHECKOUT_SESSION_ID}';
    }

    // Builds the cancel return URL used when Stripe redirects back after a cancelled payment. //
    private function cancelUrl(int $orderId): string
    {
        return $this->baseUrl() . '/payments/cancel?order_id=' . $orderId;
    }

    // Resolves the public base URL used for Stripe return URLs. //
    private function baseUrl(): string
    {
        $requestHost = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));

        if ($requestHost !== '') {
            $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            return ($https ? 'https' : 'http') . '://' . $requestHost;
        }

        $envUrl = trim((string) getenv('APP_URL'));
        return $envUrl !== '' ? rtrim($envUrl, '/') : 'http://localhost:8085';
    }

    // Runs one payment write operation inside a DB transaction with automatic rollback. //
    private function runInTransaction(callable $callback): mixed
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $result = $callback();
            $pdo->commit();
            return $result;
        } catch (\Throwable $throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $throwable;
        }
    }

    // Ensures that the user is logged in before online payment access. //
    private function assertLoggedIn(int $userId): void
    {
        if ($userId <= 0) {
            throw new UnauthorizedException('Please log in to continue to payment.');
        }
    }
}





