<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Order\IOnlinePaymentService;
use App\Services\Order\OnlinePaymentService;
use RuntimeException;

final class PaymentController extends Controller
{
    public function __construct(private ?IOnlinePaymentService $onlinePaymentService = null)
    {
        $this->onlinePaymentService = $this->onlinePaymentService ?? OnlinePaymentService::createDefault();
    }

    /**
     * Starts a real Stripe Checkout payment from the active cart.
     */
    public function payFromCart(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $redirect = $this->onlinePaymentService->startPaymentFromCart($userId);
            $this->redirectToStripeOrOrder($redirect->orderId, $redirect->checkoutUrl, $redirect->started);
        } catch (RuntimeException $exception) {
            $this->fail('/checkout', $exception->getMessage());
        }
    }

    /**
     * Starts another real Stripe Checkout payment attempt for a pending order.
     */
    public function payForOrder(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $orderId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $redirect = $this->onlinePaymentService->startPaymentForOrder($userId, $orderId);
            $this->redirectToStripeOrOrder($redirect->orderId, $redirect->checkoutUrl, $redirect->started);
        } catch (RuntimeException $exception) {
            $this->fail('/orders/' . $orderId, $exception->getMessage());
        }
    }

    /**
     * Handles the Stripe success return and completes the order after verifying the Checkout Session.
     */
    public function success(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $orderId = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;
        $sessionId = (string) ($_GET['session_id'] ?? '');

        try {
            $result = $this->onlinePaymentService->handleSuccessReturn($userId, $orderId, $sessionId);
            $message = $result->emailSent
                ? 'Payment successful. Your tickets are ready.'
                : 'Payment successful. Your tickets are ready, but the email could not be sent.';
            $this->ok('/orders/' . $result->orderId, $message);
        } catch (RuntimeException $exception) {
            $this->fail('/orders/' . $orderId, $exception->getMessage());
        }
    }

    /**
     * Handles the Stripe cancel return so the order stays payable within the 24-hour window.
     */
    public function cancel(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $orderId = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;

        try {
            $this->onlinePaymentService->handleCancelReturn($userId, $orderId);
            $this->ok('/orders/' . $orderId, 'Payment cancelled. You can retry within 24 hours.');
        } catch (RuntimeException $exception) {
            $this->fail('/orders/' . $orderId, $exception->getMessage());
        }
    }

    /**
     * Handles Stripe webhooks and completes paid sessions idempotently.
     */
    public function webhook(array $vars = []): void
    {
        $payload = file_get_contents('php://input') ?: '';
        $signatureHeader = (string) ($_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '');

        try {
            $this->onlinePaymentService->handleWebhook($payload, $signatureHeader);
            http_response_code(200);
            echo 'ok';
            exit;
        } catch (RuntimeException $exception) {
            http_response_code(400);
            echo $exception->getMessage();
            exit;
        }
    }

    /**
     * Redirects to Stripe when the session started or back to the order page when session creation failed.
     */
    private function redirectToStripeOrOrder(int $orderId, string $checkoutUrl, bool $started): void
    {
        if ($started && $checkoutUrl !== '') {
            header('Location: ' . $checkoutUrl);
            exit;
        }

        $this->ok('/orders/' . $orderId, 'Order placed. Online payment could not be started, so retry from the order page.');
    }
}