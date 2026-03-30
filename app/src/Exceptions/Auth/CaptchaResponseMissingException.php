<?php

namespace App\Exceptions\Auth;

final class CaptchaResponseMissingException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Please complete the captcha challenge.');
    }
}
