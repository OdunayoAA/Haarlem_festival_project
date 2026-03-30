<?php

namespace App\Exceptions\Auth;

final class UsernameAlreadyExistsException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Username already exists. Please choose another username.');
    }
}
