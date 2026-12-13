<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckInValidationException;
use App\Models\Hotel;
use App\Services\PmsProviderResolver;
use Illuminate\Http\JsonResponse;

class CheckInController extends Controller
{
    public function __construct(
        private readonly PmsProviderResolver $pmsProviderResolver
    ) {}

    public function checkIn(string $reservationId): JsonResponse
    {
        $hotel = Hotel::current();
        $reservation = $hotel->reservations()->findOrFail($reservationId);

        $provider = $this->pmsProviderResolver->resolve($hotel);

        try {
            $result = $provider->checkInGuest($reservation->pms_reservation_id);
        } catch (CheckInValidationException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        $reservation->update([
            'status' => 'CHECKEDIN',
        ]);

        return response()->json($result);
    }
}
