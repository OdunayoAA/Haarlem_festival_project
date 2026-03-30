<?php

namespace App\Exceptions\Validation;

final class InvalidEmailException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Enter a valid email');
    }
}
