<?php

namespace App\Models\Auth;

final class RegistrationCaptchaChallenge
{
    public function __construct(
        public readonly string $question,
        public readonly string $token,
    ) {}
}
