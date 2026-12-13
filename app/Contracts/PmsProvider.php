<?php

namespace App\Contracts;

use App\Data\CheckInResult;
use App\Data\PmsReservation;
use App\Data\PmsRoom;
use App\Exceptions\PmsResourceNotFoundException;

interface PmsProvider
{
    /**
     * @throws PmsResourceNotFoundException When the PMS does not know the reservation
     * @throws \Exception When the PMS API fails
     */
    public function getReservation(string $pmsReservationId): PmsReservation;

    /**
     * @throws PmsResourceNotFoundException When the PMS does not know the room
     * @throws \Exception When the PMS API fails
     */
    public function getRoom(string $pmsRoomId): PmsRoom;

    /**
     * Executes the check-in in the PMS. Business rules are enforced by the caller,
     * implementations only translate the command to the PMS API.
     *
     * @throws \Exception When the PMS API fails
     */
    public function checkIn(string $pmsReservationId): CheckInResult;
}
