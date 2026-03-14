<?php

namespace App\Services\Mail;

use PHPMailer\PHPMailer\PHPMailer;

final class MailService implements IMailService
{
    public static function createDefault(): self
    {
        return new self();
    }

    // Store SMTP config in a private property(cached) to avoid reloading it from environment variables on every email send, improving performance and ensuring consistent configuration across all email operations.
    private array $smtpConfig;

    //Validates SMTP config once at object creation and store it for reuse
    public function __construct()
    {
        $this->smtpConfig = $this->loadSmtpConfig();
    }

    // A general-purpose method to send an email using PHPMailer, which is used by specific methods like sendResetLink and sendVerifyEmailLink to send different types of emails with appropriate subjects and content.
    public function send(string $toEmail, string $subject, string $htmlBody, string $textBody = ''): void
    {
        $mailer = $this->createMailer();
        $mailer->addAddress($toEmail);
        $mailer->Subject = $subject;
        $mailer->isHTML(true);
        $mailer->Body = $htmlBody;
        $mailer->AltBody = $textBody !== '' ? $textBody : strip_tags($htmlBody);
        $mailer->send();
    }

    // -----------------------
    // Reset / verify (uses src/Views/emails/email.php)
    // -----------------------
    public function sendResetLink(string $toEmail, string $token): void
    {
        $resetLink = $this->baseUrl() . '/resetPassword?token=' . urlencode($token);
        $html = $this->renderEmail(['type' => 'reset', 'link' => $resetLink]);
        $this->send($toEmail, 'Reset your password', $html, "Reset your password: {$resetLink}");
    }

    public function sendVerifyEmailLink(string $toEmail, string $token): void
    {
        $verificationLink = $this->baseUrl() . '/verifyEmail?token=' . urlencode($token);
        $html = $this->renderEmail(['type' => 'verify', 'link' => $verificationLink]);
        $this->send($toEmail, 'Verify your email', $html, "Verify your email: {$verificationLink}");
    }

    // -----------------------
    // Ticket confirmation
    // uses src/Views/emails/email.php with type='ticket'
    // -----------------------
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
    ): void {
        $html = $this->renderEmail([
            'type'      => 'ticket',
            'link'      => $ticketLink,
            'name'      => $name,
            'event' => $eventName,
            'date' => $eventDate,
            'location'  => $location,
            'ticketType' => $ticketType,
            'quantity'  => (string)$quantity,
            'orderId'   => $orderId,
        ]);

        $subject = "Ticket confirmation (#{$orderId})";
        $text = "Hi {$name},\n\n"
            . "Your ticket is confirmed.\n"
            . "Event: {$eventName}\n"
            . "Date: {$eventDate}\n"
            . "Location: {$location}\n"
            . "Ticket: {$ticketType}\n"
            . "Qty: {$quantity}\n"
            . "Order: {$orderId}\n\n"
            . "View ticket: {$ticketLink}\n";

        $this->send($toEmail, $subject, $html, $text);
    }

    // -----------------------
    // helpers
    // -----------------------
    private function renderEmail(array $vars): string
    {
        $path = __DIR__ . '/../Views/emails/email.php';
        if (!is_file($path)) throw new \RuntimeException("Missing template: $path");
        extract($vars, EXTR_SKIP);
        ob_start();
        require $path;
        return ob_get_clean();
    }

    // Load SMTP configuration from environment variables and validate that all required settings are present, throwing an exception if any are missing to prevent misconfigured mail sending.
    private function loadSmtpConfig(): array
    {
        $smtpConfig = [
            'host' => getenv('SMTP_HOST'),
            'port' => (int)(getenv('SMTP_PORT') ?: 587),
            'user' => getenv('SMTP_USER'),
            'pass' => getenv('SMTP_PASS'),
            'from' => getenv('SMTP_FROM'),
            'from_name' => getenv('SMTP_FROM_NAME') ?: 'Haarlem Festival',
        ];

        if (($smtpConfig['host'] ?? '') === '' || ($smtpConfig['user'] ?? '') === '' || ($smtpConfig['pass'] ?? '') === '' || ($smtpConfig['from'] ?? '') === '') {
            throw new \Exception('SMTP is not configured. Set SMTP_HOST/SMTP_PORT/SMTP_USER/SMTP_PASS/SMTP_FROM');
        }

        return $smtpConfig;
    }

    // This method builds and return PHPMailer instance configured with the SMTP settings loaded from environment variables, allowing the send() method to use it for sending emails without needing to configure it each time.
    private function createMailer(): PHPMailer
    {
        $smtpConfig = $this->smtpConfig;
        $mailer = new PHPMailer(true);

        $mailer->isSMTP();
        $mailer->Host = $smtpConfig['host'];
        $mailer->Port = $smtpConfig['port'];
        $mailer->SMTPAuth = true;
        $mailer->Username = $smtpConfig['user'];
        $mailer->Password = $smtpConfig['pass'];
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->setFrom($smtpConfig['from'], $smtpConfig['from_name']);

        return $mailer;
    }

    // Helper method to get the base URL of the application, used for constructing links in emails. It checks if the connection is secure (HTTPS) and uses the appropriate scheme, ensuring that links in emails are correct regardless of the deployment environment.
    private function baseUrl(): string
    {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        return ($https ? 'https' : 'http') . '://' . $host;
    }
}