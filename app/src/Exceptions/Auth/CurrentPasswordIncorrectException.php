<?php

namespace App\Exceptions\Auth;

final class CurrentPasswordIncorrectException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Current password is incorrect');
    }
}
