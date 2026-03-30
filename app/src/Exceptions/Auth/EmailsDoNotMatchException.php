<?php

namespace App\Exceptions\Auth;

final class EmailsDoNotMatchException extends AuthException
{
    public function __construct()
    {
        parent::__construct('Emails do not match');
    }
}
