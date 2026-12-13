<?php

namespace App\Services\Legacy;

use App\Exceptions\PmsResourceNotFoundException;

class LegacyPmsApi
{
    /**
     * @return array{id: string, guest_name: string, room_id: string, status: string, check_in: string, check_out: string}
     */
    public function fetchReservation(string $reservationId): array
    {
        return self::reservations()[$reservationId]
            ?? throw new PmsResourceNotFoundException("Reservation not found: {$reservationId}");
    }

    /**
     * @return array{id: string, number: string, status: string}
     */
    public function getRoom(string $roomId): array
    {
        return self::rooms()[$roomId]
            ?? throw new PmsResourceNotFoundException("Room not found: {$roomId}");
    }

    /**
     * @return array{id: string, status: string, checked_in_at: string}
     */
    public function checkInGuest(string $reservationId): array
    {
        $this->fetchReservation($reservationId);

        return [
            'id' => $reservationId,
            'status' => 'CHECKEDIN',
            'checked_in_at' => now()->toIso8601String(),
        ];
    }

    /**
     * @return array<string, array{id: string, guest_name: string, room_id: string, status: string, check_in: string, check_out: string}>
     */
    private static function reservations(): array
    {
        $entries = [
            ['LG-7001', 'Alice Jansen', 'LG-RM-21', 'RESERVED', 0, 3],
            ['LG-7002', 'Bram de Vries', 'LG-RM-22', 'CHECKEDIN', -1, 2],
            ['LG-7003', 'Chloe Martin', 'LG-RM-23', 'RESERVED', 0, 4],
        ];

        $reservations = [];

        foreach ($entries as [$id, $guest, $roomId, $status, $arrivalOffset, $departureOffset]) {
            $reservations[$id] = [
                'id' => $id,
                'guest_name' => $guest,
                'room_id' => $roomId,
                'status' => $status,
                'check_in' => now()->addDays($arrivalOffset)->toDateString(),
                'check_out' => now()->addDays($departureOffset)->toDateString(),
            ];
        }

        return $reservations;
    }

    /**
     * @return array<string, array{id: string, number: string, status: string}>
     */
    private static function rooms(): array
    {
        return [
            'LG-RM-21' => ['id' => 'LG-RM-21', 'number' => '21', 'status' => 'inspected'],
            'LG-RM-22' => ['id' => 'LG-RM-22', 'number' => '22', 'status' => 'inspected'],
            'LG-RM-23' => ['id' => 'LG-RM-23', 'number' => '23', 'status' => 'dirty'],
        ];
    }
}
