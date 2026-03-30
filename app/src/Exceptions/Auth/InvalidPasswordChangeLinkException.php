<?php

namespace App\Exceptions\Auth;

final class InvalidPasswordChangeLinkException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Invalid or expired password change link');
    }
}
