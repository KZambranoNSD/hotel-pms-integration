<?php

namespace App\Contracts;

interface PmsProvider
{
    /**
     * Check in a guest for the given PMS reservation ID.
     *
     * @return array{id: string, status: string, checked_in_at: string}
     *
     * @throws \App\Exceptions\CheckInValidationException When validation fails (reservation not valid, room not ready)
     * @throws \Exception When PMS API error occurs
     */
    public function checkInGuest(string $pmsReservationId): array;
}
