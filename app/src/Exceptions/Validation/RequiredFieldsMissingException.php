<?php

namespace App\Exceptions\Validation;

final class RequiredFieldsMissingException extends ValidationException
{
    public function __construct()
    {
        parent::__construct('All fields are required');
    }
}
