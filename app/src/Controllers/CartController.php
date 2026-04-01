<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Order\IOrderService;
use App\Services\Order\OrderService;
use App\ViewModels\Order\CartCatalogViewModel;
use App\ViewModels\Order\CartPageViewModel;
use App\ViewModels\Order\ProgramPageViewModel;
use RuntimeException;

final class CartController extends Controller
{
    public static function createDefault(): self
    {
        return new self(OrderService::createDefault());
    }

    public function __construct(private IOrderService $orderService) {}

    /**
     * Loads the shared cart page and the optional event selection catalog.
     */
    public function index(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $eventId = isset($_GET['event']) && ctype_digit((string) $_GET['event']) ? (int) $_GET['event'] : null;

        try {
            $catalog = $eventId !== null ? CartCatalogViewModel::fromCatalog($this->orderService->getCatalogForEvent($eventId)) : null;
            $this->view('orders/cart', [
                'viewModel' => CartPageViewModel::fromData($this->orderService->getCart($userId), $catalog),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('orders/cart', [
                'viewModel' => CartPageViewModel::fromData($this->orderService->getCart($userId), null),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    /**
     * Redirects the existing program CTA links into the shared cart flow.
     */
    public function startEvent(array $vars = []): void
    {
        $this->requireLogin();
        $eventId = (int) ($vars['id'] ?? 0);
        $this->ok('/cart?event=' . $eventId, 'Select tickets for this event.');
    }

    /**
     * Adds one selected ticket option into the shared pending order.
     */
    public function addTicket(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $eventId = (int) ($_POST['event_id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->orderService->addTicketToCart($userId, (int) ($_POST['ticket_price_id'] ?? 0), (int) ($_POST['quantity'] ?? 1));
            $this->ok('/cart?event=' . $eventId, 'Ticket added to cart.');
        } catch (RuntimeException $exception) {
            $this->fail('/cart?event=' . $eventId, $exception->getMessage());
        }
    }

    /**
     * Adds one selected festival pass into the shared pending order.
     */
    public function addPass(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $eventId = (int) ($_POST['event_id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->orderService->addFestivalPassToCart($userId, (int) ($_POST['festival_pass_id'] ?? 0), (int) ($_POST['quantity'] ?? 1));
            $this->ok('/cart?event=' . $eventId, 'Festival pass added to cart.');
        } catch (RuntimeException $exception) {
            $this->fail('/cart?event=' . $eventId, $exception->getMessage());
        }
    }

    /**
     * Updates one existing cart item quantity.
     */
    public function updateItem(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $orderItemId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->orderService->updateCartItemQuantity($userId, $orderItemId, (int) ($_POST['quantity'] ?? 0));
            $this->ok('/cart', 'Cart updated.');
        } catch (RuntimeException $exception) {
            $this->fail('/cart', $exception->getMessage());
        }
    }

    /**
     * Removes one cart item from the current pending order.
     */
    public function removeItem(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $orderItemId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->orderService->removeCartItem($userId, $orderItemId);
            $this->ok('/cart', 'Item removed from cart.');
        } catch (RuntimeException $exception) {
            $this->fail('/cart', $exception->getMessage());
        }
    }

    /**
     * Loads the personal program from the user's stored orders.
     */
    public function program(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        try {
            $this->view('orders/program', [
                'viewModel' => ProgramPageViewModel::fromOrders($this->orderService->getUserOrders($userId)),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('orders/program', [
                'viewModel' => ProgramPageViewModel::fromOrders([]),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }
}
