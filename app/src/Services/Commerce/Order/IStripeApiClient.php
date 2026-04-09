<?php

namespace App\Services\Commerce\Order;

use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\OrderLine;
use App\Models\Commerce\Order\StripeCheckoutSessionData;
use App\Models\Database\User\User;

interface IStripeApiClient
{
    /**
     * @param OrderLine[] $orderLines
     */
    public function createCheckoutSession(Order $order, User $user, array $orderLines, string $successUrl, string $cancelUrl): StripeCheckoutSessionData;

    public function retrieveCheckoutSession(string $sessionId): StripeCheckoutSessionData;
}