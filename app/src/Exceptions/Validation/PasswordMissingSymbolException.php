<?php

namespace App\Exceptions\Validation;

final class PasswordMissingSymbolException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Password must contain at least one symbol (e.g. ! @ # $)');
    }
}
