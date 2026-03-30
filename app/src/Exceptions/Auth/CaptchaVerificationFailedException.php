<?php

namespace App\Exceptions\Auth;

final class CaptchaVerificationFailedException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Captcha verification failed. Please try again.');
    }
}
