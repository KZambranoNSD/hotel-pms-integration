<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckInValidationException;
use App\Models\Hotel;
use App\Services\CheckIn\CheckInService;
use Illuminate\Http\JsonResponse;

class CheckInController extends Controller
{
    public function __construct(
        private readonly CheckInService $checkInService
    ) {}

    public function checkIn(string $reservationId): JsonResponse
    {
        $hotel = Hotel::current();
        $reservation = $hotel->reservations()->findOrFail($reservationId);

        try {
            $result = $this->checkInService->checkIn($hotel, $reservation);
        } catch (CheckInValidationException $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'reason' => $e->reason,
            ], 422);
        }

        $reservation->update(['status' => 'CHECKEDIN']);

        return response()->json($result->toArray());
    }
}
