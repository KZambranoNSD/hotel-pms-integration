<?php

namespace App\Services;

class CheckInValidationMessages
{
    public const string ReservationInvalidState = 'Reservation is not in a valid state for check-in.';

    public const string RoomNotReady = 'Room is not ready for check-in.';
}
