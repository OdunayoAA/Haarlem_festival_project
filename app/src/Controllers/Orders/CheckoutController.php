<?php

namespace App\Controllers\Orders;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Framework\Controller;
use App\Services\Commerce\Order\CheckoutService;
use App\Services\Commerce\Order\ICheckoutService;
use App\ViewModels\Order\CheckoutPageViewModel;
use App\ViewModels\Order\OrderDetailPageViewModel;

final class CheckoutController extends Controller
{
    // Builds the default checkout controller dependencies. //
    public static function createWithDefaultDependencies(): self
    {
        return new self(CheckoutService::createWithDefaultDependencies());
    }

    // Stores the shared checkout service dependency. //
    public function __construct(private ICheckoutService $checkoutService) {}

    // Get: loads the checkout page from the current active cart. //
    public function index(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();

        try {
            $this->view('orders/checkout', [
                'viewModel' => CheckoutPageViewModel::fromCheckout($this->checkoutService->getCheckout($userId)),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (ConflictException | NotFoundException $exception) {
            $this->fail('/cart', $exception->getMessage());
        }
    }

    // Get: loads one user-owned order detail page. //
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
        } catch (NotFoundException $exception) {
            $this->fail('/program', $exception->getMessage());
        }
    }
}
