<?php

namespace App\Exceptions\Auth;

final class EmailMustBeDifferentException extends AuthException
{
    public function __construct()
    {
        parent::__construct('New email must be different from current email');
    }
}
