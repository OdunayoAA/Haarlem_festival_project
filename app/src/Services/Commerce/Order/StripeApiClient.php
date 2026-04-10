<?php

namespace App\Services\Commerce\Order;

use App\Exceptions\ConflictException;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\PurchasedItem;
use App\Models\Commerce\Order\StripeCheckoutSessionData;
use App\Models\Database\User\User;

final class StripeApiClient implements IStripeApiClient
{
    private const API_BASE_URL = 'https://api.stripe.com/v1';

    // Creates one hosted Stripe Checkout Session for the current order. //
    public function createCheckoutSession(Order $order, User $user, array $purchasedItems, string $successUrl, string $cancelUrl): StripeCheckoutSessionData
    {
        $response = $this->post('/checkout/sessions', $this->checkoutPayload($order, $user, $purchasedItems, $successUrl, $cancelUrl));

        return new StripeCheckoutSessionData(
            id: (string) ($response['id'] ?? ''),
            url: (string) ($response['url'] ?? ''),
            status: (string) ($response['status'] ?? ''),
            paymentStatus: (string) ($response['payment_status'] ?? ''),
            orderId: $order->id ?? 0,
        );
    }

    // Retrieves one Stripe Checkout Session for payment return and webhook verification. //
    public function retrieveCheckoutSession(string $sessionId): StripeCheckoutSessionData
    {
        $response = $this->get('/checkout/sessions/' . urlencode($sessionId));

        return new StripeCheckoutSessionData(
            id: (string) ($response['id'] ?? ''),
            url: (string) ($response['url'] ?? ''),
            status: (string) ($response['status'] ?? ''),
            paymentStatus: (string) ($response['payment_status'] ?? ''),
            orderId: (int) ($response['metadata']['order_id'] ?? 0),
        );
    }

    // Sends one authenticated Stripe POST request and returns the decoded payload. //
    private function post(string $path, array $payload): array
    {
        return $this->request('POST', $path, $payload);
    }

    // Sends one authenticated Stripe GET request and returns the decoded payload. //
    private function get(string $path): array
    {
        return $this->request('GET', $path, []);
    }

    // Performs one raw Stripe API request with cURL. //
    private function request(string $method, string $path, array $payload): array
    {
        $secretKey = trim((string) getenv('STRIPE_SECRET_KEY'));

        if ($secretKey === '') {
            throw new ConflictException('Stripe is not configured. Set STRIPE_SECRET_KEY in the PHP environment.');
        }

        $curl = curl_init();
        $url = rtrim(self::API_BASE_URL, '/') . $path;

        if ($method === 'GET' && $payload !== []) {
            $url .= '?' . http_build_query($payload);
        }

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => $method === 'POST',
            CURLOPT_POSTFIELDS => $method === 'POST' ? http_build_query($payload) : null,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $secretKey,
            ],
        ]);

        $body = curl_exec($curl);
        $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        $curl = null;

        if ($body === false || $curlError !== '') {
            throw new ConflictException('Unable to connect to the payment provider right now.');
        }

        $decoded = json_decode($body, true);

        if (!is_array($decoded)) {
            throw new ConflictException('Stripe returned an invalid response.');
        }

        if ($httpCode >= 400) {
            throw new ConflictException('Unable to start the payment right now. Please try again.');
        }

        return $decoded;
    }

    // Builds the Checkout Session payload from the current purchased items. //
    private function checkoutPayload(Order $order, User $user, array $purchasedItems, string $successUrl, string $cancelUrl): array
    {
        $payload = [
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'customer_email' => $user->email,
            'locale' => 'auto',
            'metadata[order_id]' => (string) ($order->id ?? 0),
            'payment_method_types[0]' => 'ideal',
            'payment_method_types[1]' => 'card',
        ];

        $lineItemIndex = 0;

        foreach ($purchasedItems as $line) {
            if ($line->unitPrice <= 0.0) {
                continue;
            }

            $payload['line_items[' . $lineItemIndex . '][price_data][currency]'] = 'eur';
            $payload['line_items[' . $lineItemIndex . '][price_data][product_data][name]'] = $line->eventTitle . ' - ' . $line->lineTitle;
            if (trim($line->lineSubtitle) !== '') {
                $payload['line_items[' . $lineItemIndex . '][price_data][product_data][description]'] = $line->lineSubtitle;
            }
            $payload['line_items[' . $lineItemIndex . '][price_data][unit_amount]'] = (string) max(0, (int) round($line->unitPrice * 100));
            $payload['line_items[' . $lineItemIndex . '][quantity]'] = (string) $line->quantity;
            $lineItemIndex++;
        }

        if ($lineItemIndex === 0) {
            throw new ConflictException('No paid checkout items are available.');
        }

        return $payload;
    }
}
