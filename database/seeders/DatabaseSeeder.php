<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Reservation;
use App\Services\Stubs\MewsStubs;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $legacyHotel = Hotel::create([
            'uuid' => 'hotel-legacy-demo',
            'name' => 'Legacy Grand Hotel',
            'pms_provider' => 'legacy',
            'pms_config' => null,
        ]);

        $mewsHotel = Hotel::create([
            'uuid' => 'hotel-mews-demo',
            'name' => 'Mews Riverside Hotel',
            'pms_provider' => 'mews',
            'pms_config' => null,
        ]);

        $legacyHotel->makeCurrent();

        $this->seedReservations($legacyHotel, [
            ['legacy-ready', 'LG-7001', 'LG-RM-21', 'Alice Jansen', 0, 3, 'RESERVED'],
            ['legacy-in-house', 'LG-7002', 'LG-RM-22', 'Bram de Vries', -1, 2, 'CHECKEDIN'],
            ['legacy-room-dirty', 'LG-7003', 'LG-RM-23', 'Chloe Martin', 0, 4, 'RESERVED'],
        ]);

        $this->seedReservations($mewsHotel, [
            ['mews-ready', MewsStubs::RESERVATION_READY, MewsStubs::ROOM_CLEAN, 'Dana Okafor', 0, 3, 'CONFIRMED'],
            ['mews-in-house', MewsStubs::RESERVATION_IN_HOUSE, MewsStubs::ROOM_INSPECTED, 'Elias Lindqvist', -1, 2, 'STARTED'],
            ['mews-room-dirty', MewsStubs::RESERVATION_ROOM_DIRTY, MewsStubs::ROOM_DIRTY, 'Farah Haddad', 0, 4, 'CONFIRMED'],
        ]);
    }

    /**
     * @param  list<array{string, string, string, string, int, int, string}>  $rows  id, PMS reservation id, PMS room id, guest, arrival offset in days, departure offset in days, local status
     */
    private function seedReservations(Hotel $hotel, array $rows): void
    {
        foreach ($rows as [$id, $pmsReservationId, $pmsRoomId, $guest, $arrivalOffset, $departureOffset, $status]) {
            Reservation::create([
                'id' => $id,
                'hotel_id' => $hotel->id,
                'pms_reservation_id' => $pmsReservationId,
                'pms_resource_id' => $pmsRoomId,
                'guest_name' => $guest,
                'arrival_date' => now()->addDays($arrivalOffset)->toDateString(),
                'departure_date' => now()->addDays($departureOffset)->toDateString(),
                'status' => $status,
            ]);
        }
    }
}
