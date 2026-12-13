<?php

namespace App\Services\CheckIn\Rules;

use App\Contracts\CheckInRule;
use App\Enums\ReservationStatus;
use App\Exceptions\CheckInValidationException;
use App\Services\CheckIn\CheckInContext;
use App\Services\CheckIn\CheckInValidationMessages;

class ReservationMustBeReserved implements CheckInRule
{
    public function validate(CheckInContext $context): void
    {
        if ($context->reservation->status !== ReservationStatus::Reserved) {
            throw new CheckInValidationException(
                CheckInValidationMessages::ReservationInvalidState,
                'reservation_invalid_state',
            );
        }
    }
}
