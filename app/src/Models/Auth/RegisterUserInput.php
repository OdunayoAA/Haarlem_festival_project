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
        public readonly string $captchaResponse,
    ) {}

    /** @param array<string,mixed> $post */
    // Builds the typed registration input from the raw request payload. //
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
            captchaResponse: (string) ($post['g-recaptcha-response'] ?? ''),
        );
    }

    /** @return array<string,string> */
    // Returns the safe old-input payload for redisplaying the registration form. //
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
