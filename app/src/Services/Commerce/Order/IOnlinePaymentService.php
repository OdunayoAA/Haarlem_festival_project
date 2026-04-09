<?php

namespace App\Services\Commerce\Order;

use App\Models\Commerce\Order\PaymentCompletionResult;
use App\Models\Commerce\Order\PaymentRedirect;

interface IOnlinePaymentService
{
    public function startPaymentFromCart(int $userId): PaymentRedirect;

    public function startPaymentForOrder(int $userId, int $orderId): PaymentRedirect;

    public function handleSuccessReturn(int $userId, int $orderId, string $sessionId): PaymentCompletionResult;

    public function handleCancelReturn(int $userId, int $orderId): void;

    public function handleWebhook(string $payload, string $signatureHeader): void;
}