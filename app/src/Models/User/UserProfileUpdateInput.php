<?php

namespace App\Models\User;

final class UserProfileUpdateInput
{
    public function __construct(
        public readonly string $name,
        public readonly string $username,
        public readonly ?string $phone,
        public readonly ?string $address,
    ) {}

    // This method maps the submitted profile form into the shared typed input model. //
    public static function fromPost(array $post): self
    {
        return new self(
            name: trim((string) ($post['name'] ?? '')),
            username: (string) ($post['username'] ?? ''),
            phone: self::optional($post, 'phone'),
            address: self::optional($post, 'address'),
        );
    }

    // This method normalizes one optional profile field so empty values become null. //
    private static function optional(array $post, string $key): ?string
    {
        $value = trim((string) ($post[$key] ?? ''));
        return $value === '' ? null : $value;
    }
}
