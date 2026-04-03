<?php

namespace App\Services\Order;

use App\Models\Order\OrderCart;
use App\Models\Order\OrderCatalog;
use App\Models\Order\UserOrder;

interface IOrderService
{
    public function countCartItems(int $userId): int;

    public function getCart(int $userId): OrderCart;

    public function getCatalogForEvent(int $eventId): OrderCatalog;

    public function addTicketToCart(int $userId, int $ticketPriceId, int $quantity): void;

    public function addFestivalPassToCart(int $userId, int $festivalPassId, int $quantity): void;

    public function updateCartItemQuantity(int $userId, int $orderItemId, int $quantity): void;

    public function removeCartItem(int $userId, int $orderItemId): void;

    public function addReservationSelectionToCart(int $userId, int $sessionId, int $adults, int $children, string $dietary): void;

    public function updateReservationDetails(int $userId, int $orderItemId, int $adults, int $children, string $dietary): void;

    /**
     * @return UserOrder[]
     */
    public function getUserOrders(int $userId): array;
}