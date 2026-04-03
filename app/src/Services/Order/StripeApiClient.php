<?php

namespace App\Services\Order;

use App\Models\Order\OrderLine;
use App\Models\Order\StripeCheckoutSessionData;
use App\Models\Order;
use App\Models\User\User;
use RuntimeException;

final class StripeApiClient implements IStripeApiClient
{
    private const API_BASE_URL = 'https://api.stripe.com/v1';

    /**
     * Creates one hosted Stripe Checkout Session for the current order.
     * Uses no mapper dependencies.
     *
     * @param OrderLine[] $orderLines
     */
    public function createCheckoutSession(Order $order, User $user, array $orderLines, string $successUrl, string $cancelUrl): StripeCheckoutSessionData
    {
        $response = $this->post('/checkout/sessions', $this->checkoutPayload($order, $user, $orderLines, $successUrl, $cancelUrl));

        return new StripeCheckoutSessionData(
            id: (string) ($response['id'] ?? ''),
            url: (string) ($response['url'] ?? ''),
            status: (string) ($response['status'] ?? ''),
            paymentStatus: (string) ($response['payment_status'] ?? ''),
            orderId: $order->id ?? 0,
        );
    }

    /**
     * Retrieves one Stripe Checkout Session so the payment return and webhook flows can verify it.
     * Uses no mapper dependencies.
     */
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

    /**
     * Sends one authenticated Stripe POST request and returns the decoded JSON payload.
     * Uses no mapper dependencies.
     */
    private function post(string $path, array $payload): array
    {
        return $this->request('POST', $path, $payload);
    }

    /**
     * Sends one authenticated Stripe GET request and returns the decoded JSON payload.
     * Uses no mapper dependencies.
     */
    private function get(string $path): array
    {
        return $this->request('GET', $path, []);
    }

    /**
     * Performs one raw Stripe API request with cURL.
     * Uses no mapper dependencies.
     */
    private function request(string $method, string $path, array $payload): array
    {
        $secretKey = trim((string) getenv('STRIPE_SECRET_KEY'));

        if ($secretKey === '') {
            throw new RuntimeException('Stripe is not configured. Set STRIPE_SECRET_KEY in the PHP environment.');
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
        // PHP 8.5 deprecates curl_close for CurlHandle; releasing the handle is unnecessary.
        $curl = null;

        if ($body === false || $curlError !== '') {
            throw new RuntimeException('Stripe request failed: ' . $curlError);
        }

        $decoded = json_decode($body, true);

        if (!is_array($decoded)) {
            throw new RuntimeException('Stripe returned an invalid response.');
        }

        if ($httpCode >= 400) {
            $message = (string) ($decoded['error']['message'] ?? 'Stripe request failed.');
            throw new RuntimeException($message);
        }

        return $decoded;
    }

    /**
     * Builds the Checkout Session form payload from the current order lines.
     * Uses no mapper dependencies.
     *
     * @param OrderLine[] $orderLines
     */
    private function checkoutPayload(Order $order, User $user, array $orderLines, string $successUrl, string $cancelUrl): array
    {
        $payload = [
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'customer_email' => $user->email,
            'locale' => 'auto',
            'metadata[order_id]' => (string) ($order->id ?? 0),
        ];

        foreach ($orderLines as $index => $line) {
            if ($line->unitPrice <= 0.0) {
                throw new RuntimeException('Free tickets cannot be purchased through checkout.');
            }

            $payload['line_items[' . $index . '][price_data][currency]'] = 'eur';
            $payload['line_items[' . $index . '][price_data][product_data][name]'] = $line->eventTitle . ' - ' . $line->lineTitle;
            $payload['line_items[' . $index . '][price_data][product_data][description]'] = $line->lineSubtitle;
            $payload['line_items[' . $index . '][price_data][unit_amount]'] = (string) max(0, (int) round($line->unitPrice * 100));
            $payload['line_items[' . $index . '][quantity]'] = (string) $line->quantity;
        }

        return $payload;
    }
}