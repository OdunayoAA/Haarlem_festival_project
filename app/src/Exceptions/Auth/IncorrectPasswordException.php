<?php

namespace App\Exceptions\Auth;

final class IncorrectPasswordException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Incorrect password');
    }
}
