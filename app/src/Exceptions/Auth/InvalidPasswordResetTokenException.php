<?php

namespace App\Exceptions\Auth;

final class InvalidPasswordResetTokenException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Invalid or expired token');
    }
}
