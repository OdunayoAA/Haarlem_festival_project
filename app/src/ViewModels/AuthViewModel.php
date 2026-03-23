<?php

namespace App\ViewModels;

use App\Models\Auth\RegistrationCaptchaChallenge;

final class AuthViewModel
{
    public string $css = '/css/auth.css';
    public string $title;

    /** @var array<string,mixed> */
    public array $old;

    public string $token;
    public string $captchaQuestion;
    public string $captchaToken;

    /**
     * @param array<string,mixed> $old
     */
    public function __construct(string $title, array $old = [], string $token = '', string $captchaQuestion = '', string $captchaToken = '')
    {
        $this->title = $title;
        $this->old = $old;
        $this->token = $token;
        $this->captchaQuestion = $captchaQuestion;
        $this->captchaToken = $captchaToken;
    }

    public static function login(array $old = []): self
    {
        return new self('Login', $old);
    }

    public static function register(array $old = [], ?RegistrationCaptchaChallenge $captcha = null): self
    {
        return new self(
            title: 'Sign up',
            old: $old,
            captchaQuestion: $captcha?->question ?? '',
            captchaToken: $captcha?->token ?? '',
        );
    }

    public static function forgotPassword(array $old = []): self
    {
        return new self('Forgot password', $old);
    }

    public static function changePassword(array $old = []): self
    {
        return new self('Change password', $old);
    }

    public static function resetPassword(string $token): self
    {
        return new self('Reset password', [], $token);
    }

    public static function changeEmail(array $old = []): self
    {
        return new self('Change email', $old);
    }
}
