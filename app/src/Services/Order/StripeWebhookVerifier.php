<?php

namespace App\Services\Order;

use RuntimeException;

final class StripeWebhookVerifier implements IStripeWebhookVerifier
{
    private const DEFAULT_TOLERANCE_SECONDS = 300;

    /**
     * Verifies one Stripe webhook signature against the configured webhook secret.
     * Uses no mapper dependencies.
     */
    public function verify(string $payload, string $signatureHeader): void
    {
        $secret = trim((string) getenv('STRIPE_WEBHOOK_SECRET'));

        if ($secret === '') {
            throw new RuntimeException('Stripe webhook verification is not configured. Set STRIPE_WEBHOOK_SECRET.');
        }

        [$timestamp, $signatures] = $this->parseSignatureHeader($signatureHeader);

        if (abs(time() - $timestamp) > self::DEFAULT_TOLERANCE_SECONDS) {
            throw new RuntimeException('Stripe webhook signature has expired.');
        }

        $signedPayload = $timestamp . '.' . $payload;
        $expectedSignature = hash_hmac('sha256', $signedPayload, $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expectedSignature, $signature)) {
                return;
            }
        }

        throw new RuntimeException('Invalid Stripe webhook signature.');
    }

    /**
     * Parses the Stripe-Signature header into its timestamp and v1 signatures.
     * Uses no mapper dependencies.
     *
     * @return array{0:int,1:string[]}
     */
    private function parseSignatureHeader(string $signatureHeader): array
    {
        $timestamp = 0;
        $signatures = [];

        foreach (explode(',', $signatureHeader) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, '');

            if ($key === 't') {
                $timestamp = (int) $value;
            }

            if ($key === 'v1' && $value !== '') {
                $signatures[] = $value;
            }
        }

        if ($timestamp <= 0 || $signatures === []) {
            throw new RuntimeException('Missing Stripe webhook signature values.');
        }

        return [$timestamp, $signatures];
    }
}