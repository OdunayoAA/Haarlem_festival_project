<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\Order\OrderLine;
use App\Models\Order\StripeCheckoutSessionData;
use App\Models\User\User;

interface IStripeApiClient
{
    /**
     * @param OrderLine[] $orderLines
     */
    public function createCheckoutSession(Order $order, User $user, array $orderLines, string $successUrl, string $cancelUrl): StripeCheckoutSessionData;

    public function retrieveCheckoutSession(string $sessionId): StripeCheckoutSessionData;
}