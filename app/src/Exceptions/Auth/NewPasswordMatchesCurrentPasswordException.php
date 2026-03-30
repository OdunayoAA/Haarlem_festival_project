<?php

namespace App\Exceptions\Auth;

final class NewPasswordMatchesCurrentPasswordException extends AuthException
{
    public function __construct()
    {
        parent::__construct('New password must be different from your current password');
    }
}
