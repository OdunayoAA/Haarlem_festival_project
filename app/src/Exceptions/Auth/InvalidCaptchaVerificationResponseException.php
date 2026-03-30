<?php

namespace App\Exceptions\Auth;

final class InvalidCaptchaVerificationResponseException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Captcha verification returned an invalid response.');
    }
}
