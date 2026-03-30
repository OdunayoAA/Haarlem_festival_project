<?php

namespace App\Exceptions\Validation;

final class NameRequiredException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('Name is required');
    }
}
