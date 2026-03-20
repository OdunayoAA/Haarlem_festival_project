<?php

namespace App\Models\Auth;

final class RegisterUserInput
{
    public function __construct(
        public readonly string $name,
        public readonly string $username,
        public readonly string $email,
        public readonly string $password,
        public readonly string $confirmPassword,
        public readonly string $phone,
        public readonly string $address,
        public readonly string $captchaToken,
        public readonly string $captchaAnswer,
    ) {}

    /**
     * Builds the typed registration input from the raw request payload.
     *
     * @param array<string,mixed> $post
     */
    public static function fromPost(array $post): self
    {
        return new self(
            name: (string) ($post['name'] ?? ''),
            username: (string) ($post['username'] ?? ''),
            email: (string) ($post['email'] ?? ''),
            password: (string) ($post['password'] ?? ''),
            confirmPassword: (string) ($post['confirm'] ?? ''),
            phone: (string) ($post['phone'] ?? ''),
            address: (string) ($post['address'] ?? ''),
            captchaToken: (string) ($post['captcha_token'] ?? ''),
            captchaAnswer: (string) ($post['captcha_answer'] ?? ''),
        );
    }

    /**
     * Returns the safe old-input payload for redisplaying the registration form.
     *
     * @return array<string,string>
     */
    public function toOldInput(): array
    {
        return [
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
        ];
    }
}
