<?php

namespace App\Exceptions\Auth;

final class InvalidEmailVerificationLinkException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Invalid or expired verification link');
    }
}
