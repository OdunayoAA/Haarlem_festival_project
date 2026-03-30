<?php

namespace App\Exceptions\Validation;

final class PasswordMissingNumberException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Password must contain at least one number (0-9)');
    }
}
