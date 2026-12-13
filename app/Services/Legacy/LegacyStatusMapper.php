<?php

namespace App\Services\Legacy;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;

class LegacyStatusMapper
{
    public static function reservationStatus(string $status): ReservationStatus
    {
        return match ($status) {
            'RESERVED' => ReservationStatus::Reserved,
            'CHECKEDIN' => ReservationStatus::CheckedIn,
            'CHECKEDOUT' => ReservationStatus::CheckedOut,
            'CANCELLED' => ReservationStatus::Cancelled,
            default => ReservationStatus::Unknown,
        };
    }

    public static function roomStatus(string $status): RoomStatus
    {
        return match ($status) {
            'inspected' => RoomStatus::Ready,
            'dirty' => RoomStatus::Dirty,
            'out_of_service' => RoomStatus::OutOfService,
            default => RoomStatus::Unknown,
        };
    }
}
