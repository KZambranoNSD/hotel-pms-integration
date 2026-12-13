<?php

namespace App\Services;

use App\Contracts\PmsProvider;
use App\Exceptions\CheckInValidationException;
use App\Services\Mews\MewsApiClient;

class MewsPmsProvider implements PmsProvider
{
    public function __construct(
        private readonly MewsApiClient $mewsClient
    ) {}

    public function checkInGuest(string $pmsReservationId): array
    {
        $result = $this->mewsClient->getReservations([$pmsReservationId]);
        $reservations = $result['Reservations'];

        if (empty($reservations)) {
            throw new CheckInValidationException("Reservation not found: {$pmsReservationId}");
        }

        $reservation = $reservations[0];

        if (($reservation['State'] ?? '') !== 'Confirmed') {
            throw new CheckInValidationException(CheckInValidationMessages::ReservationInvalidState);
        }

        $assignedResourceId = $reservation['AssignedResourceId'] ?? null;

        if (! $assignedResourceId) {
            throw new CheckInValidationException(CheckInValidationMessages::RoomNotReady);
        }

        $resourcesResult = $this->mewsClient->getResources([$assignedResourceId]);
        $resources = $resourcesResult['Resources'];

        if (empty($resources)) {
            throw new CheckInValidationException(CheckInValidationMessages::RoomNotReady);
        }

        $resource = $resources[0];

        if (($resource['State'] ?? '') !== 'Clean') {
            throw new CheckInValidationException(CheckInValidationMessages::RoomNotReady);
        }

        $this->mewsClient->startReservation($pmsReservationId);

        return [
            'id' => $pmsReservationId,
            'status' => 'Started',
            'checked_in_at' => now()->toIso8601String(),
        ];
    }
}
