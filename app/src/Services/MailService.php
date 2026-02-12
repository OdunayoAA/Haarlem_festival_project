<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;

final class MailService implements IMailService
{
    public static function createDefault(): self
    {
        return new self();
    }

    private array $cfg;

    public function __construct()
    {
        $this->cfg = $this->cfg();
    }

    public function send(string $toEmail, string $subject, string $htmlBody, string $textBody = ''): void
    {
        $m = $this->mailer();
        $m->addAddress($toEmail);
        $m->Subject = $subject;
        $m->isHTML(true);
        $m->Body = $htmlBody;
        $m->AltBody = $textBody !== '' ? $textBody : strip_tags($htmlBody);
        $m->send();
    }

    // -----------------------
    // Reset / verify (uses src/Views/emails/email.php)
    // -----------------------
    public function sendResetLink(string $toEmail, string $token): void
    {
        $l = $this->baseUrl() . '/resetPassword?token=' . urlencode($token);
        $html = $this->renderEmail(['type' => 'reset', 'link' => $l]);
        $this->send($toEmail, 'Reset your password', $html, "Reset your password: {$l}");
    }

    public function sendVerifyEmailLink(string $toEmail, string $token): void
    {
        $l = $this->baseUrl() . '/verifyEmail?token=' . urlencode($token);
        $html = $this->renderEmail(['type' => 'verify', 'link' => $l]);
        $this->send($toEmail, 'Verify your email', $html, "Verify your email: {$l}");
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

    private function cfg(): array
    {
        $c = [
            'host' => getenv('SMTP_HOST'),
            'port' => (int)(getenv('SMTP_PORT') ?: 587),
            'user' => getenv('SMTP_USER'),
            'pass' => getenv('SMTP_PASS'),
            'from' => getenv('SMTP_FROM'),
            'from_name' => getenv('SMTP_FROM_NAME') ?: 'Haarlem Festival',
        ];

        if (($c['host'] ?? '') === '' || ($c['user'] ?? '') === '' || ($c['pass'] ?? '') === '' || ($c['from'] ?? '') === '') {
            throw new \Exception('SMTP is not configured. Set SMTP_HOST/SMTP_PORT/SMTP_USER/SMTP_PASS/SMTP_FROM');
        }

        return $c;
    }

    private function mailer(): PHPMailer
    {
        $c = $this->cfg;
        $m = new PHPMailer(true);

        $m->isSMTP();
        $m->Host = $c['host'];
        $m->Port = $c['port'];
        $m->SMTPAuth = true;
        $m->Username = $c['user'];
        $m->Password = $c['pass'];
        $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $m->setFrom($c['from'], $c['from_name']);

        return $m;
    }

    private function baseUrl(): string
    {
        $h = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        return ($https ? 'https' : 'http') . '://' . $h;
    }
}