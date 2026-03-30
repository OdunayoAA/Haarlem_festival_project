<?php

namespace App\Exceptions\Validation;

final class InvalidRoleException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Invalid role');
    }
}
