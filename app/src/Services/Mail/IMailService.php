<?php

namespace App\Services\Mail;

interface IMailService
{
    public function send(string $toEmail, string $subject, string $htmlBody, string $textBody = ''): void;

    public function sendResetLink(string $toEmail, string $token): void;

    public function sendVerifyEmailLink(string $toEmail, string $token): void;

    // Ticket confirmation 
    public function sendTicketConfirmation(
        string $toEmail,
        string $name,
        string $eventName,
        string $eventDate,
        string $location,
        string $ticketType,
        int $quantity,
        string $orderId,
        string $ticketLink
    ): void;
}