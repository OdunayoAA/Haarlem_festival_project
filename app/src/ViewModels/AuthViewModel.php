<?php

namespace App\ViewModels;

final class AuthViewModel
{
    public string $css = '/css/auth.css';
    public string $title;

    /** @var array<string,mixed> */
    public array $old;

    public string $token;

    /**
     * @param array<string,mixed> $old
     */
    public function __construct(string $title, array $old = [], string $token = '')
    {
        $this->title = $title;
        $this->old   = $old;
        $this->token = $token;
    }

    public static function login(array $old = []): self
    {
        return new self('Login', $old);
    }

    public static function register(array $old = []): self
    {
        return new self('Sign up', $old);
    }

    public static function forgotPassword(): self
    {
        return new self('Forgot password');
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