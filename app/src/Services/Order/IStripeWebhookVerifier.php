<?php

namespace App\Services\Order;

interface IStripeWebhookVerifier
{
    public function verify(string $payload, string $signatureHeader): void;
}