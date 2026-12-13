<?php

namespace App\Contracts;

use App\Exceptions\CheckInValidationException;
use App\Services\CheckIn\CheckInContext;

interface CheckInRule
{
    /**
     * @throws CheckInValidationException When the check-in must not proceed
     */
    public function validate(CheckInContext $context): void;
}
