<?php

namespace App\Services\Mail;

use App\Models\Mail\MailAttachment;

interface IMailService
{
    /**
     * @param MailAttachment[] $attachments
     */
    public function send(string $toEmail, string $subject, string $htmlBody, string $textBody = '', array $attachments = []): void;

    public function sendResetLink(string $toEmail, string $token): void;

    public function sendVerifyEmailLink(string $toEmail, string $token): void;
    public function sendPasswordChangeVerificationLink(string $toEmail, string $token): void;

    public function sendPendingOrderConfirmation(
        string $toEmail,
        string $name,
        string $orderId,
        string $totalAmount,
        string $paymentDueAt,
        string $manageLink
    ): void;

    /**
     * @param MailAttachment[] $attachments
     */
    public function sendPaidOrderConfirmation(
        string $toEmail,
        string $name,
        string $orderId,
        string $totalAmount,
        string $manageLink,
        array $attachments = []
    ): void;
}
