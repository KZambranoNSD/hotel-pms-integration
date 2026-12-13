<?php

namespace Tests\Support;

use App\Contracts\PmsProvider;
use App\Data\CheckInResult;
use App\Data\PmsReservation;
use App\Data\PmsRoom;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;

class FakePmsProvider implements PmsProvider
{
    public int $roomLookups = 0;

    public bool $checkedIn = false;

    public function __construct(
        public PmsReservation $reservation,
        public ?PmsRoom $room = null,
    ) {}

    public static function with(
        ReservationStatus $reservationStatus = ReservationStatus::Reserved,
        RoomStatus $roomStatus = RoomStatus::Ready,
        string $arrival = 'today',
        ?string $roomId = 'room-1',
    ): self {
        return new self(
            new PmsReservation('res-1', $roomId, $reservationStatus, now()->modify($arrival), now()->addDays(2)),
            new PmsRoom('room-1', '101', $roomStatus),
        );
    }

    public function getReservation(string $pmsReservationId): PmsReservation
    {
        return $this->reservation;
    }

    public function getRoom(string $pmsRoomId): PmsRoom
    {
        $this->roomLookups++;

        return $this->room;
    }

    public function checkIn(string $pmsReservationId): CheckInResult
    {
        $this->checkedIn = true;

        return new CheckInResult($pmsReservationId, 'CHECKEDIN', now()->toIso8601String());
    }
}
