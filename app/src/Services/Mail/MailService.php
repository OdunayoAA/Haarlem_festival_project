<?php

namespace App\Services\Mail;

use App\Models\Mail\MailAttachment;
use App\ViewModels\Mail\EmailMessageViewModel;
use PHPMailer\PHPMailer\PHPMailer;

final class MailService implements IMailService
{
    private array $smtpConfig;

    public static function createDefault(): self
    {
        return new self();
    }

    // This constructor loads SMTP config once so every send call reuses validated settings. //
    public function __construct()
    {
        $this->smtpConfig = $this->loadSmtpConfig();
    }

    // This method sends one email using shared SMTP config, HTML body, text fallback, and optional attachments. //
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

    // This method builds a reset-password link, renders the shared template, then sends the reset email. //
    public function sendResetLink(string $toEmail, string $token): void
    {
        $resetLink = $this->baseUrl() . '/resetPassword?token=' . urlencode($token);
        $html = $this->renderEmail([
            'type' => 'reset',
            'link' => $resetLink,
        ]);

        $this->send($toEmail, 'Reset your password', $html, "Reset your password: {$resetLink}");
    }

    // This method builds the verify-email link, renders the shared template, then sends the verification email. //
    public function sendVerifyEmailLink(string $toEmail, string $token): void
    {
        $verificationLink = $this->baseUrl() . '/verifyEmail?token=' . urlencode($token);
        $html = $this->renderEmail([
            'type' => 'verify',
            'link' => $verificationLink,
        ]);

        $this->send($toEmail, 'Verify your email', $html, "Verify your email: {$verificationLink}");
    }

    // This method builds the password-change verification link, renders the template, then sends that email. //
    public function sendPasswordChangeVerificationLink(string $toEmail, string $token): void
    {
        $verificationLink = $this->baseUrl() . '/verifyPasswordChange?token=' . urlencode($token);
        $html = $this->renderEmail([
            'type' => 'password_change',
            'link' => $verificationLink,
        ]);

        $this->send($toEmail, 'Verify your password change', $html, "Verify your password change: {$verificationLink}");
    }

    // This method sends the paid-order confirmation with order summary text and optional invoice/ticket attachments. //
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

    // This method renders the shared email PHP template with passed variables and returns final HTML content. //
    private function renderEmail(array $vars): string
    {
        $path = __DIR__ . '/../../Views/emails/email.php';

        if (!is_file($path)) {
            throw new \RuntimeException('Missing template: ' . $path);
        }

        $viewModel = EmailMessageViewModel::fromTemplateVars($vars);
        ob_start();
        require $path;
        return (string) ob_get_clean();
    }

    // This method reads SMTP env values and throws early when required config is missing or incomplete. //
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

    // This method creates and configures PHPMailer with SMTP auth, TLS, and default sender identity. //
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

    // This method attaches in-memory files to the message and safely skips values that are not MailAttachment objects. //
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

    // This method converts a local app path into an absolute URL so email links always open correctly. //
    private function absoluteUrl(string $path): string
    {
        if ($path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return $this->baseUrl() . '/' . ltrim($path, '/');
    }

    // This method resolves base URL from current request host first, then APP_URL, then localhost fallback. //
    private function baseUrl(): string
    {
        $requestHost = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));

        if ($requestHost !== '') {
            $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            return ($https ? 'https' : 'http') . '://' . $requestHost;
        }

        $envUrl = trim((string) getenv('APP_URL'));
        return $envUrl !== '' ? rtrim($envUrl, '/') : 'http://localhost:8085';
    }
}
