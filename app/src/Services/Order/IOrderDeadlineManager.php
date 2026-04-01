<?php

namespace App\Services\Order;

interface IOrderDeadlineManager
{
    public function releaseExpiredPendingReservations(): void;
}