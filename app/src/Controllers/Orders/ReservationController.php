<?php

namespace App\Controllers\Orders;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Controller;
use App\Services\Commerce\Order\IOrderService;
use App\Services\Commerce\Order\OrderService;

final class ReservationController extends Controller
{
    public static function createWithDefaultDependencies(): self
    {
        return new self(OrderService::createWithDefaultDependencies());
    }

    public function __construct(
        private IOrderService $orderService,
    ) {}

    // Post: updates one reservation line inside the current cart. //
    public function update(array $vars = []): void
    {
        $this->requireLogin();

        $userId = $this->sessionUserId();
        $orderItemId = (int) ($vars['id'] ?? 0);
        $adults = (int) ($_POST['adults'] ?? 1);
        $children = (int) ($_POST['children'] ?? 0);
        $dietary = trim((string) ($_POST['dietary'] ?? ''));

        try {
            $this->requireCsrfToken();
            $this->orderService->updateReservationDetails($userId, $orderItemId, $adults, $children, $dietary);
            $this->ok('/cart', 'Reservation updated.');
        } catch (ValidationException | NotFoundException | ConflictException | ForbiddenException $exception) {
            $this->fail('/cart', $exception->getMessage());
        }
    }

    // Post: stores one new reservation selection in the current cart. //
    public function store(): void
    {
        $this->requireLogin();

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
            $this->requireCsrfToken();
            $this->orderService->addReservationSelectionToCart($userId, $sessionId, $adults, $children, $dietary);
            $this->ok('/cart', 'Reservation added to cart.');
        } catch (ValidationException | NotFoundException | ConflictException | ForbiddenException $exception) {
            $this->fail($_SERVER['HTTP_REFERER'] ?? '/cart', $exception->getMessage());
        }
    }
}
