<?php

namespace App\Controllers\Orders;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Controller;
use App\Services\Commerce\Order\IOrderService;
use App\Services\Commerce\Order\OrderService;
use App\ViewModels\Order\CartCatalogViewModel;
use App\ViewModels\Order\CartPageViewModel;
use App\ViewModels\Order\ProgramPageViewModel;

final class CartController extends Controller
{
    // Builds the default cart controller dependencies. //
    public static function createWithDefaultDependencies(): self
    {
        return new self(OrderService::createWithDefaultDependencies());
    }

    // Stores the shared cart service dependency. //
    public function __construct(private IOrderService $orderService) {}

    // Get: loads the shared cart page and the optional event selection catalog. //
    public function index(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
        $eventId = isset($_GET['event']) && ctype_digit((string) $_GET['event']) ? (int) $_GET['event'] : null;

        try {
            $catalog = $eventId !== null
                ? CartCatalogViewModel::fromCatalog($this->orderService->getCatalogForEvent($eventId))
                : null;

            $this->view('orders/cart', [
                'viewModel' => CartPageViewModel::fromData($this->orderService->getCart($userId), $catalog),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (NotFoundException $exception) {
            $this->error($exception->getMessage());
            $this->view('orders/cart', [
                'viewModel' => CartPageViewModel::fromData($this->orderService->getCart($userId), null),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // Get: redirects the existing program CTA links into the shared cart flow. //
    public function startEvent(array $vars = []): void
    {
        $this->requireLogin();
        $eventId = (int) ($vars['id'] ?? 0);
        $this->ok('/cart?event=' . $eventId, 'Select tickets for this event.');
    }

    // Post: adds one selected ticket option into the shared cart. //
    public function addTicket(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
        $eventId = (int) ($_POST['event_id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->orderService->addTicketToCart($userId, (int) ($_POST['ticket_price_id'] ?? 0), (int) ($_POST['quantity'] ?? 1));
            $this->ok('/cart?event=' . $eventId, 'Ticket added to cart.');
        } catch (ValidationException | NotFoundException | ConflictException | ForbiddenException $exception) {
            $this->fail('/cart?event=' . $eventId, $exception->getMessage());
        }
    }

    // Post: adds one selected festival pass into the shared cart. //
    public function addPass(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
        $eventId = (int) ($_POST['event_id'] ?? 0);
        $redirect = $this->passRedirect($eventId);

        try {
            $this->requireCsrfToken();
            $this->orderService->addFestivalPassToCart($userId, (int) ($_POST['festival_pass_id'] ?? 0), (int) ($_POST['quantity'] ?? 1));
            $this->ok($redirect, 'Festival pass added to cart.');
        } catch (ValidationException | NotFoundException | ConflictException | ForbiddenException $exception) {
            $this->fail($redirect, $exception->getMessage());
        }
    }

    // Builds the redirect used after one festival-pass add action. //
    private function passRedirect(int $eventId): string
    {
        $returnTo = trim((string) ($_POST['return_to'] ?? ''));

        if (str_starts_with($returnTo, '/')) {
            return $returnTo;
        }

        return $eventId > 0 ? '/cart?event=' . $eventId : '/cart';
    }

    // Post: updates one existing cart item quantity. //
    public function updateItem(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
        $orderItemId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->orderService->updateCartItemQuantity($userId, $orderItemId, (int) ($_POST['quantity'] ?? 0));
            $this->ok('/cart', 'Cart updated.');
        } catch (ValidationException | NotFoundException | ConflictException | ForbiddenException $exception) {
            $this->fail('/cart', $exception->getMessage());
        }
    }

    // Post: removes one cart item from the current cart. //
    public function removeItem(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
        $orderItemId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->orderService->removeCartItem($userId, $orderItemId);
            $this->ok('/cart', 'Item removed from cart.');
        } catch (NotFoundException | ConflictException | ForbiddenException $exception) {
            $this->fail('/cart', $exception->getMessage());
        }
    }

    // Get: loads the personal program from the user's stored orders. //
    public function program(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();

        $this->view('orders/program', [
            'viewModel' => ProgramPageViewModel::fromOrders($this->orderService->getUserOrders($userId)),
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
