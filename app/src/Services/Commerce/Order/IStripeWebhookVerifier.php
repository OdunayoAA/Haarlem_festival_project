<?php

namespace App\Services\Commerce\Order;

interface IStripeWebhookVerifier
{
    public function verify(string $payload, string $signatureHeader): void;
}