<?php

namespace App\Models;

final class User
{
  public function __construct(
    public int $id,
    public string $role,               // 'admin' | 'visitor'
    public string $name,
    public string $email,
    public string $password_hash,

    public ?string $phone = null,
    public ?string $address = null,

    // forgot/reset password
    public ?string $reset_token_hash = null,
    public ?string $reset_expires_at = null,

    public string $created_at = '',

    // email verification / change-email verification
    public ?string $email_verified_at = null,
    public ?string $email_verify_token_hash = null,
    public ?string $email_verify_expires_at = null
  ) {}
}