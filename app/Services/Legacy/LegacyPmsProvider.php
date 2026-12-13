<?php

namespace App\Services\Legacy;

use App\Contracts\PmsProvider;
use App\Data\CheckInResult;
use App\Data\PmsReservation;
use App\Data\PmsRoom;
use Illuminate\Support\Carbon;

class LegacyPmsProvider implements PmsProvider
{
    public function __construct(
        private readonly LegacyPmsApi $legacyApi
    ) {}

    public function getReservation(string $pmsReservationId): PmsReservation
    {
        $reservation = $this->legacyApi->fetchReservation($pmsReservationId);

        return new PmsReservation(
            id: $reservation['id'],
            roomId: $reservation['room_id'],
            status: LegacyStatusMapper::reservationStatus($reservation['status']),
            arrivalDate: Carbon::parse($reservation['check_in']),
            departureDate: Carbon::parse($reservation['check_out']),
        );
    }

    public function getRoom(string $pmsRoomId): PmsRoom
    {
        $room = $this->legacyApi->getRoom($pmsRoomId);

        return new PmsRoom(
            id: $room['id'],
            name: $room['number'],
            status: LegacyStatusMapper::roomStatus($room['status']),
        );
    }

    public function checkIn(string $pmsReservationId): CheckInResult
    {
        $result = $this->legacyApi->checkInGuest($pmsReservationId);

        return new CheckInResult(
            id: $result['id'],
            status: $result['status'],
            checkedInAt: $result['checked_in_at'],
        );
    }
}
