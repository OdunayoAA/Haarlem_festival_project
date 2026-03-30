<?php

namespace App\Exceptions\Validation;

final class PasswordTooShortException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Password must be at least 8 characters');
    }
}
