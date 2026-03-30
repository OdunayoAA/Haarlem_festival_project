<?php

namespace App\Exceptions\Auth;

final class UserNotFoundException extends AuthException
{
    public function __construct()
    {
        parent::__construct('User not found');
    }
}
