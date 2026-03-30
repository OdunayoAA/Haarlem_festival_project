<?php

namespace App\Exceptions\Validation;

final class InvalidUsernameException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Username must be 3+ characters and use only letters, numbers, dots, underscores, or hyphens');
    }
}
