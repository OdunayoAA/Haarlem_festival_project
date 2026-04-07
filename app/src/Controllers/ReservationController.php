<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Order\IOrderService;
use App\Services\Order\OrderService;
use RuntimeException;

final class ReservationController extends Controller
{
    public static function createDefault(): self
    {
        return new self(OrderService::createDefault());
    }

    public function __construct(
        private IOrderService $orderService,
    ) {}

    public function update(array $vars = []): void
    {
        $this->requireLogin();
        $this->requireCsrfToken();

        $userId      = $this->sessionUserId();
        $orderItemId = (int) ($vars['id'] ?? 0);
        $adults      = (int) ($_POST['adults'] ?? 1);
        $children    = (int) ($_POST['children'] ?? 0);
        $dietary     = trim((string) ($_POST['dietary'] ?? ''));

        try {
            $this->orderService->updateReservationDetails($userId, $orderItemId, $adults, $children, $dietary);
            $this->ok('/cart', 'Reservation updated.');
        } catch (\RuntimeException $exception) {
            $this->fail('/cart', $exception->getMessage());
        }
    }

    public function store(): void
    {
        $this->requireLogin();
        $this->requireCsrfToken();

        $userId = $this->sessionUserId();
        $sessionId = (int) ($_POST['session_id'] ?? 0);
        $adults = (int) ($_POST['adults'] ?? 0);
        $children = (int) ($_POST['children'] ?? 0);
        $dietary = trim((string) ($_POST['dietary'] ?? ''));

        if ($sessionId <= 0) {
            $this->fail($_SERVER['HTTP_REFERER'] ?? '/cart', 'Please choose a session.');
            return;
        }

        if (($adults + $children) <= 0) {
            $adults = max(1, $adults);
        }

        try {
            $this->orderService->addReservationSelectionToCart(
                $userId,
                $sessionId,
                $adults,
                $children,
                $dietary
            );
            $this->ok('/cart', 'Reservation added to cart.');
        } catch (RuntimeException $exception) {
            $this->fail($_SERVER['HTTP_REFERER'] ?? '/cart', $exception->getMessage());
        } catch (\Throwable $exception) {
            $this->fail($_SERVER['HTTP_REFERER'] ?? '/cart', 'Reservation failed: ' . $exception->getMessage());
        }
    }
}
