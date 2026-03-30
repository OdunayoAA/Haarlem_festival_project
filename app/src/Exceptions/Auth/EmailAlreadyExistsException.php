<?php

namespace App\Exceptions\Auth;

final class EmailAlreadyExistsException extends AuthException
{
    public function __construct(string $message = "Email already exists. Please login or use 'Forgot password'.")
    {
        parent::__construct($message);
    }
}
