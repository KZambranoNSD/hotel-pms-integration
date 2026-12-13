<?php

namespace App\Services\Mews;

use App\Contracts\PmsProvider;
use App\Data\CheckInResult;
use App\Data\PmsReservation;
use App\Data\PmsRoom;
use App\Exceptions\PmsResourceNotFoundException;
use Illuminate\Support\Carbon;

class MewsPmsProvider implements PmsProvider
{
    public function __construct(
        private readonly MewsApiClient $mewsClient
    ) {}

    public function getReservation(string $pmsReservationId): PmsReservation
    {
        $reservation = $this->mewsClient->getReservations([$pmsReservationId])['Reservations'][0]
            ?? throw new PmsResourceNotFoundException("Reservation not found: {$pmsReservationId}");

        return new PmsReservation(
            id: $reservation['Id'],
            roomId: $reservation['AssignedResourceId'] ?? null,
            status: MewsStatusMapper::reservationStatus($reservation['State'] ?? ''),
            arrivalDate: Carbon::parse($reservation['StartUtc']),
            departureDate: Carbon::parse($reservation['EndUtc']),
        );
    }

    public function getRoom(string $pmsRoomId): PmsRoom
    {
        $resource = $this->mewsClient->getResources([$pmsRoomId])['Resources'][0]
            ?? throw new PmsResourceNotFoundException("Room not found: {$pmsRoomId}");

        return new PmsRoom(
            id: $resource['Id'],
            name: $resource['Name'],
            status: MewsStatusMapper::roomStatus($resource['State'] ?? ''),
        );
    }

    public function checkIn(string $pmsReservationId): CheckInResult
    {
        $this->mewsClient->startReservation($pmsReservationId);

        return new CheckInResult(
            id: $pmsReservationId,
            status: 'Started',
            checkedInAt: now()->toIso8601String(),
        );
    }
}
