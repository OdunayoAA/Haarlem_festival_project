<?php

namespace App\Exceptions\Auth;

final class CaptchaNotConfiguredException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Registration is temporarily unavailable. Google reCAPTCHA is not configured.');
    }
}
