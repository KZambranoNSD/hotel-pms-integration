<?php

namespace App\Services\CheckIn\Rules;

use App\Contracts\CheckInRule;
use App\Enums\RoomStatus;
use App\Exceptions\CheckInValidationException;
use App\Exceptions\PmsResourceNotFoundException;
use App\Services\CheckIn\CheckInContext;
use App\Services\CheckIn\CheckInValidationMessages;

class RoomMustBeReady implements CheckInRule
{
    public function validate(CheckInContext $context): void
    {
        try {
            $room = $context->room();
        } catch (PmsResourceNotFoundException) {
            $room = null;
        }

        if ($room === null || $room->status !== RoomStatus::Ready) {
            throw new CheckInValidationException(
                CheckInValidationMessages::RoomNotReady,
                'room_not_ready',
            );
        }
    }
}
