<?php

namespace App\Services\Captcha;

use App\Models\Auth\RegistrationCaptchaChallenge;

interface IGoogleRecaptchaService
{
    // This method creates the public registration captcha challenge for the register page. //
    public function createChallenge(): RegistrationCaptchaChallenge;

    // This method validates the submitted registration captcha response. //
    public function validateResponse(string $responseToken, string $remoteIp = ''): void;
}
