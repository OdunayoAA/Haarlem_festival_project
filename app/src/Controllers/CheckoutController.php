<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Order\CheckoutService;
use App\Services\Order\ICheckoutService;
use App\ViewModels\Order\CheckoutPageViewModel;
use App\ViewModels\Order\OrderDetailPageViewModel;
use RuntimeException;

final class CheckoutController extends Controller
{
    public function __construct(private ?ICheckoutService $checkoutService = null)
    {
        $this->checkoutService = $this->checkoutService ?? CheckoutService::createDefault();
    }

    /**
     * Loads the checkout page from the current active cart.
     */
    public function index(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        try {
            $this->view('orders/checkout', [
                'viewModel' => CheckoutPageViewModel::fromCheckout($this->checkoutService->getCheckout($userId)),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->fail('/cart', $exception->getMessage());
        }
    }

    /**
     * Places the current cart as a pending-payment order with a 24-hour payment window.
     */
    public function payLater(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $result = $this->checkoutService->placeOrderForLaterPayment($userId);
            $message = $result->emailSent
                ? 'Order placed. A confirmation email has been sent.'
                : 'Order placed. The confirmation email could not be sent.';
            $this->ok('/orders/' . $result->orderId, $message);
        } catch (RuntimeException $exception) {
            $this->fail('/checkout', $exception->getMessage());
        }
    }

    /**
     * Loads one user-owned order detail page.
     */
    public function detail(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $orderId = (int) ($vars['id'] ?? 0);

        try {
            $this->view('orders/detail', [
                'viewModel' => OrderDetailPageViewModel::fromOrder($this->checkoutService->getOrderDetail($userId, $orderId)),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->fail('/program', $exception->getMessage());
        }
    }
}