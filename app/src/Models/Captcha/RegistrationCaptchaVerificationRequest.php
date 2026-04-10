<?php

namespace App\Models\Captcha;

final class RegistrationCaptchaVerificationRequest
{
    // This method creates the captcha verification request model. //
    public function __construct(
        public readonly string $secretKey,
        public readonly string $responseToken,
        public readonly string $remoteIp,
    ) {}
}
