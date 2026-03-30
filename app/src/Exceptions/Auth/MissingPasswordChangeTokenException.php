<?php

namespace App\Exceptions\Auth;

final class MissingPasswordChangeTokenException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Missing password change token');
    }
}
