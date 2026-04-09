<?php

namespace App\Models\Database\User;

final class User
{
    public function __construct(
        public int $id,
        public string $role,
        public string $name,
        public string $username,
        public string $email,
        public string $password_hash,
        public ?string $phone = null,
        public ?string $address = null,
        public ?string $profile_image_path = null,
        public ?string $reset_token_hash = null,
        public ?string $reset_expires_at = null,
        public string $created_at = '',
        public ?string $email_verified_at = null,
        public ?string $email_verify_token_hash = null,
        public ?string $email_verify_expires_at = null,
        public ?string $pending_password_hash = null,
        public ?string $pending_password_token_hash = null,
        public ?string $pending_password_expires_at = null,
    ) {}
}
