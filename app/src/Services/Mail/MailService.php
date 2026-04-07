<?php

namespace App\Services\Mail;

use App\Models\Mail\MailAttachment;
use PHPMailer\PHPMailer\PHPMailer;

final class MailService implements IMailService
{
    private array $smtpConfig;

    public static function createDefault(): self
    {
        return new self();
    }

    /**
     * Loads and validates the SMTP configuration once for the lifetime of the mail service.
     */
    public function __construct()
    {
        $this->smtpConfig = $this->loadSmtpConfig();
    }

    /**
     * Sends one rendered email through the shared SMTP configuration.
     *
     * @param MailAttachment[] $attachments
     */
    public function send(string $toEmail, string $subject, string $htmlBody, string $textBody = '', array $attachments = []): void
    {
        $mailer = $this->createMailer();
        $mailer->addAddress($toEmail);
        $mailer->Subject = $subject;
        $mailer->isHTML(true);
        $mailer->Body = $htmlBody;
        $mailer->AltBody = $textBody !== '' ? $textBody : trim(strip_tags($htmlBody));
        $this->attachFiles($mailer, $attachments);
        $mailer->send();
    }

    /**
     * Sends the password-reset email using the shared email template.
     */
    public function sendResetLink(string $toEmail, string $token): void
    {
        $resetLink = $this->baseUrl() . '/resetPassword?token=' . urlencode($token);
        $html = $this->renderEmail([
            'type' => 'reset',
            'link' => $resetLink,
        ]);

        $this->send($toEmail, 'Reset your password', $html, "Reset your password: {$resetLink}");
    }

    /**
     * Sends the email-verification message using the shared email template.
     */
    public function sendVerifyEmailLink(string $toEmail, string $token): void
    {
        $verificationLink = $this->baseUrl() . '/verifyEmail?token=' . urlencode($token);
        $html = $this->renderEmail([
            'type' => 'verify',
            'link' => $verificationLink,
        ]);

        $this->send($toEmail, 'Verify your email', $html, "Verify your email: {$verificationLink}");
    }

    /**
     * Sends the password-change verification email using the shared email template.
     */
    public function sendPasswordChangeVerificationLink(string $toEmail, string $token): void
    {
        $verificationLink = $this->baseUrl() . '/verifyPasswordChange?token=' . urlencode($token);
        $html = $this->renderEmail([
            'type' => 'password_change',
            'link' => $verificationLink,
        ]);

        $this->send($toEmail, 'Verify your password change', $html, "Verify your password change: {$verificationLink}");
    }

    /**
     * Sends the order-placed email for orders waiting for payment within 24 hours.
     */
    public function sendPendingOrderConfirmation(
        string $toEmail,
        string $name,
        string $orderId,
        string $totalAmount,
        string $paymentDueAt,
        string $manageLink
    ): void {
        $absoluteManageLink = $this->absoluteUrl($manageLink);
        $html = $this->renderEmail([
            'type' => 'order_pending',
            'link' => $absoluteManageLink,
            'name' => $name,
            'orderId' => $orderId,
            'totalAmount' => $totalAmount,
            'paymentDueAt' => $paymentDueAt,
        ]);

        $text = "Hi {$name},\n\n"
            . "Your order {$orderId} has been placed.\n"
            . "Total: {$totalAmount}\n"
            . "Pay before: {$paymentDueAt}\n\n"
            . "Manage your order: {$absoluteManageLink}\n";

        $this->send($toEmail, "Order received (Order {$orderId})", $html, $text);
    }

    /**
     * Sends the paid-order confirmation email after a successful payment.
     *
     * @param MailAttachment[] $attachments
     */
    public function sendPaidOrderConfirmation(
        string $toEmail,
        string $name,
        string $orderId,
        string $totalAmount,
        string $manageLink,
        array $attachments = []
    ): void {
        $absoluteManageLink = $this->absoluteUrl($manageLink);
        $html = $this->renderEmail([
            'type' => 'order_paid',
            'link' => $absoluteManageLink,
            'name' => $name,
            'orderId' => $orderId,
            'totalAmount' => $totalAmount,
        ]);

        $text = "Hi {$name},\n\n"
            . "Payment for order {$orderId} was successful.\n"
            . "Total: {$totalAmount}\n\n"
            . "View your tickets and order: {$absoluteManageLink}\n";

        $this->send($toEmail, "Payment confirmed (Order {$orderId})", $html, $text, $attachments);
    }

    /**
     * Renders the shared email template with the provided variables.
     */
    private function renderEmail(array $vars): string
    {
        $path = __DIR__ . '/../../Views/emails/email.php';

        if (!is_file($path)) {
            throw new \RuntimeException('Missing template: ' . $path);
        }

        extract($vars, EXTR_SKIP);
        ob_start();
        require $path;
        return (string) ob_get_clean();
    }

    /**
     * Loads SMTP configuration from the environment and rejects incomplete setup.
     */
    private function loadSmtpConfig(): array
    {
        $smtpConfig = [
            'host' => getenv('SMTP_HOST'),
            'port' => (int) (getenv('SMTP_PORT') ?: 587),
            'user' => getenv('SMTP_USER'),
            'pass' => getenv('SMTP_PASS'),
            'from' => getenv('SMTP_FROM') ?: getenv('SMTP_USER'),
            'from_name' => getenv('SMTP_FROM_NAME') ?: 'Haarlem Festival',
        ];

        if (($smtpConfig['host'] ?? '') === '' || ($smtpConfig['user'] ?? '') === '' || ($smtpConfig['pass'] ?? '') === '' || ($smtpConfig['from'] ?? '') === '') {
            throw new \RuntimeException('SMTP is not configured. Set SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, and SMTP_FROM.');
        }

        return $smtpConfig;
    }

    /**
     * Builds one PHPMailer instance from the validated SMTP configuration.
     */
    private function createMailer(): PHPMailer
    {
        $smtpConfig = $this->smtpConfig;
        $mailer = new PHPMailer(true);

        $mailer->isSMTP();
        $mailer->Host = (string) $smtpConfig['host'];
        $mailer->Port = (int) $smtpConfig['port'];
        $mailer->SMTPAuth = true;
        $mailer->Username = (string) $smtpConfig['user'];
        $mailer->Password = (string) $smtpConfig['pass'];
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->setFrom((string) $smtpConfig['from'], (string) $smtpConfig['from_name']);

        return $mailer;
    }

    /**
     * Adds the provided typed attachments to the outgoing email.
     *
     * @param MailAttachment[] $attachments
     */
    private function attachFiles(PHPMailer $mailer, array $attachments): void
    {
        foreach ($attachments as $attachment) {
            if (!$attachment instanceof MailAttachment) {
                continue;
            }

            $mailer->addStringAttachment(
                $attachment->content,
                $attachment->fileName,
                PHPMailer::ENCODING_BASE64,
                $attachment->mimeType
            );
        }
    }

    /**
     * Converts one application path into an absolute public URL for email links.
     */
    private function absoluteUrl(string $path): string
    {
        if ($path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return $this->baseUrl() . '/' . ltrim($path, '/');
    }

    /**
     * Resolves the public base URL used when emails need absolute links.
     */
    private function baseUrl(): string
    {
        $requestHost = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));

        if ($requestHost !== '') {
            $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            return ($https ? 'https' : 'http') . '://' . $requestHost;
        }

        $envUrl = trim((string) getenv('APP_URL'));
        return $envUrl !== '' ? rtrim($envUrl, '/') : 'http://localhost:8083';
    }
}

