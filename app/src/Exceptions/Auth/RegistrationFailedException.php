<?php

namespace App\Exceptions\Auth;

final class RegistrationFailedException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Registration failed.');
    }
}
