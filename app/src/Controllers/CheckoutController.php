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
    public static function createDefault(): self
    {
        return new self(CheckoutService::createDefault());
    }

    public function __construct(private ICheckoutService $checkoutService) {}

    /**
     * Loads the checkout page from the current active cart.
     */
    public function index(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();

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
     * Loads one user-owned order detail page.
     */
    public function detail(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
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
