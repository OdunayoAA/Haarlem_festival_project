<?php

namespace App\Exceptions\Validation;

final class PasswordTooCommonException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Please choose a less common password');
    }
}
