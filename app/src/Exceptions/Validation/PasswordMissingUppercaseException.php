<?php

namespace App\Exceptions\Validation;

final class PasswordMissingUppercaseException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Password must contain at least one uppercase letter (A-Z)');
    }
}
