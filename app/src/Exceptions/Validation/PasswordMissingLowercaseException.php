<?php

namespace App\Exceptions\Validation;

final class PasswordMissingLowercaseException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Password must contain at least one lowercase letter (a-z)');
    }
}
