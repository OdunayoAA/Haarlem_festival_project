<?php

namespace App\Exceptions\Auth;

final class EmailNotVerifiedException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Please verify your email before logging in.');
    }
}
