<?php

namespace App\Exceptions;

use Exception;

class CheckInValidationException extends Exception
{
    public function __construct(string $message, public readonly string $reason = 'validation_failed')
    {
        parent::__construct($message);
    }
}
