<?php

namespace App\Controllers\Payments;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Framework\Controller;
use App\Models\Commerce\Order\PaymentRedirect;
use App\Services\Commerce\Order\IOnlinePaymentService;
use App\Services\Commerce\Order\OnlinePaymentService;
use App\ViewModels\Order\PaymentSuccessPageViewModel;

final class PaymentController extends Controller
{
    // Builds the default payment controller dependencies. //
    public static function createWithDefaultDependencies(): self
    {
        return new self(OnlinePaymentService::createWithDefaultDependencies());
    }

    // Stores the shared payment service dependency. //
    public function __construct(
        private IOnlinePaymentService $onlinePaymentService,
    ) {}

    /** @param array<string, string> $vars Route vars with optional `id` for retry flow. */
    // POST: starts a new Stripe payment or retries payment for one pending order. //
    public function pay(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
        $orderId = isset($vars['id']) ? (int) $vars['id'] : null;

        try {
            $this->requireCsrfToken();
            $paymentRedirect = $orderId === null
                ? $this->onlinePaymentService->startPaymentFromCart($userId)
                : $this->onlinePaymentService->startPaymentForOrder($userId, $orderId);

            $this->redirectToCheckout($paymentRedirect);
            exit;
        } catch (NotFoundException | ConflictException | ForbiddenException $exception) {
            $this->fail($orderId ? '/orders/' . $orderId : '/checkout', 'Unable to start payment right now. Please try again.');
        }
    }

    /** @param array<string, string> $vars Unused route vars. */
    // GET: handles the Stripe success return and completes the paid order. //
    public function success(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
        $orderId = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;
        $sessionId = trim((string) ($_GET['session_id'] ?? ''));

        if ($orderId <= 0 || $sessionId === '') {
            $this->fail('/program', 'Invalid payment return.');
            return;
        }

        try {
            $result = $this->onlinePaymentService->handleSuccessReturn($userId, $orderId, $sessionId);
            $this->view('orders/payment_success', [
                'viewModel' => PaymentSuccessPageViewModel::fromPaymentResult(
                    $result,
                    (string) ($this->sessionUser()['email'] ?? '')
                ),
            ]);
        } catch (NotFoundException | ConflictException $exception) {
            $this->fail('/orders/' . $orderId, 'Payment confirmation is still processing. Please check your order status in a moment.');
        }
    }

    /** @param array<string, string> $vars Unused route vars. */
    // GET: handles the Stripe cancel return so the order stays payable inside the payment window. //
    public function cancel(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
        $orderId = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;

        if ($orderId <= 0) {
            $this->fail('/checkout', 'Something went wrong. Please try again.');
            return;
        }

        $this->onlinePaymentService->handleCancelReturn($userId, $orderId);
        $this->fail('/orders/' . $orderId, 'Payment was cancelled. You can retry within the 24-hour window.');
    }

    /** @param array<string, string> $vars Unused route vars. */
    // POST: handles Stripe webhooks and completes paid sessions idempotently. //
    public function webhook(array $vars = []): void
    {
        $payload = file_get_contents('php://input') ?: '';
        $signatureHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

        $this->jsonWebhook(fn () => $this->onlinePaymentService->handleWebhook($payload, $signatureHeader));
    }

    // Redirects to checkout, confirmed zero-total orders, or the retry page on failure. //
    private function redirectToCheckout(PaymentRedirect $paymentRedirect): void
    {
        if ($paymentRedirect->started && $paymentRedirect->checkoutUrl !== '') {
            header('Location: ' . $paymentRedirect->checkoutUrl, true, 303);
            return;
        }

        $redirectPath = $paymentRedirect->orderId > 0
            ? '/orders/' . $paymentRedirect->orderId
            : '/checkout';

        $this->fail($redirectPath, 'Unable to start Stripe payment. Please try again.');
    }
}
