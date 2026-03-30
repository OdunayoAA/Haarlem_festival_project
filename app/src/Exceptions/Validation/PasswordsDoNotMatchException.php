<?php

namespace App\Exceptions\Validation;

final class PasswordsDoNotMatchException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Passwords do not match');
    }
}
