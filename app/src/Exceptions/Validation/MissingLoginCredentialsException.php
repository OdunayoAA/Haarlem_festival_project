<?php

namespace App\Exceptions\Validation;

final class MissingLoginCredentialsException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Username/email and password are required');
    }
}
