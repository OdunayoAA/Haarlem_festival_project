<?php

namespace App\Services\Mail;

interface IMailService
{
    public function send(string $toEmail, string $subject, string $htmlBody, string $textBody = ''): void;

    public function sendResetLink(string $toEmail, string $token): void;

    public function sendVerifyEmailLink(string $toEmail, string $token): void;

    public function sendPendingOrderConfirmation(
        string $toEmail,
        string $name,
        string $orderId,
        string $totalAmount,
        string $paymentDueAt,
        string $manageLink
    ): void;

    public function sendPaidOrderConfirmation(
        string $toEmail,
        string $name,
        string $orderId,
        string $totalAmount,
        string $manageLink
    ): void;
}