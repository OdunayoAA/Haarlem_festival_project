<?php

namespace App\Exceptions\Validation;

final class UsernameRequiredException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Username is required');
    }
}
