<?php

namespace App\Models\Captcha;

final class RegistrationCaptchaConfiguration
{
    // This method creates the captcha configuration model. //
    public function __construct(
        public readonly string $siteKey,
        public readonly string $secretKey,
    ) {}
}
