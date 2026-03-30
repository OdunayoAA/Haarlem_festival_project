<?php

namespace App\Exceptions\Auth;

final class CurrentPasswordRequiredException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Current password is required');
    }
}
