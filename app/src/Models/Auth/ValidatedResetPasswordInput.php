<?php

namespace App\Models\Auth;

final class ValidatedResetPasswordInput
{
    // This method creates the validated reset password input model. //
    public function __construct(
        public readonly string $token,
        public readonly string $password,
    ) {}
}
