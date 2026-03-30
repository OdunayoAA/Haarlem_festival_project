<?php

namespace App\Exceptions\Auth;

final class InvalidLoginCredentialsException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Invalid username/email or password');
    }
}
