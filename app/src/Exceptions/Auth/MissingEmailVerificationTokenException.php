<?php

namespace App\Exceptions\Auth;

final class MissingEmailVerificationTokenException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Missing verification token');
    }
}
