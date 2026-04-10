<?php

namespace App\Models\Captcha;

final class RegistrationCaptchaVerificationResult
{
    // This method creates the captcha verification result model. //
    public function __construct(
        public readonly bool $isValid,
    ) {}
}
