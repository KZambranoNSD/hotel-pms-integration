<?php

namespace App\Services\Mews;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;

/**
 * @see https://docs.mews.com/connector-api/operations/reservations#reservation-state
 * @see https://docs.mews.com/connector-api/operations/resources#resource-state
 */
class MewsStatusMapper
{
    public static function reservationStatus(string $state): ReservationStatus
    {
        return match ($state) {
            'Enquired', 'Requested', 'Optional' => ReservationStatus::Pending,
            'Confirmed' => ReservationStatus::Reserved,
            'Started' => ReservationStatus::CheckedIn,
            'Processed' => ReservationStatus::CheckedOut,
            'Canceled' => ReservationStatus::Cancelled,
            default => ReservationStatus::Unknown,
        };
    }

    public static function roomStatus(string $state): RoomStatus
    {
        return match ($state) {
            'Clean', 'Inspected' => RoomStatus::Ready,
            'Dirty' => RoomStatus::Dirty,
            'OutOfService', 'OutOfOrder' => RoomStatus::OutOfService,
            default => RoomStatus::Unknown,
        };
    }
}
