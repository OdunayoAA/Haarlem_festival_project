<?php

namespace App\Exceptions\Auth;

final class CaptchaVerificationUnavailableException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Captcha verification is temporarily unavailable. Please try again later.');
    }
}
