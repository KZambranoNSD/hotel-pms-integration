<?php

namespace App\Exceptions;

class PmsResourceNotFoundException extends CheckInValidationException
{
    public function __construct(string $message)
    {
        parent::__construct($message, 'not_found');
    }
}
