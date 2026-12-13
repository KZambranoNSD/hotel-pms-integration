<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Reservation;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $legacyHotel = Hotel::create([
            'uuid' => 'hotel-legacy-001',
            'name' => 'Legacy Grand Hotel',
            'pms_provider' => 'legacy',
            'pms_config' => null,
        ]);

        $mewsHotel = Hotel::create([
            'uuid' => 'hotel-mews-001',
            'name' => 'Mews Riverside Hotel',
            'pms_provider' => 'mews',
            'pms_config' => null,
        ]);

        $legacyHotel->makeCurrent();

        $this->seedLegacyReservations($legacyHotel);
        $this->seedMewsReservations($mewsHotel);
    }

    private function seedLegacyReservations(Hotel $hotel): void
    {
        $today = now()->toDateString();

        // RES-001: Happy path - can check in (arrives today, room is ready)
        Reservation::create([
            'id' => 'RES-001',
            'hotel_id' => $hotel->id,
            'pms_reservation_id' => 'RES-001',
            'pms_resource_id' => 'RM-101',
            'guest_name' => 'John Doe',
            'arrival_date' => $today,
            'departure_date' => now()->addDays(3)->toDateString(),
            'status' => 'RESERVED',
        ]);

        // RES-002: Already checked in (arrived yesterday)
        Reservation::create([
            'id' => 'RES-002',
            'hotel_id' => $hotel->id,
            'pms_reservation_id' => 'RES-002',
            'pms_resource_id' => 'RM-102',
            'guest_name' => 'Jane Smith',
            'arrival_date' => now()->subDay()->toDateString(),
            'departure_date' => now()->addDays(2)->toDateString(),
            'status' => 'CHECKEDIN',
        ]);

        // RES-003: Reserved but room not ready (arrives today, room dirty)
        Reservation::create([
            'id' => 'RES-003',
            'hotel_id' => $hotel->id,
            'pms_reservation_id' => 'RES-003',
            'pms_resource_id' => 'RM-103',
            'guest_name' => 'Bob Wilson',
            'arrival_date' => $today,
            'departure_date' => now()->addDays(4)->toDateString(),
            'status' => 'RESERVED',
        ]);
    }

    private function seedMewsReservations(Hotel $hotel): void
    {
        $today = now()->toDateString();

        // RES-004: Happy path - can check in (arrives today, room clean)
        Reservation::create([
            'id' => 'RES-004',
            'hotel_id' => $hotel->id,
            'pms_reservation_id' => 'mews_res_001',
            'pms_resource_id' => 'room-mews-101',
            'guest_name' => 'John Doe',
            'arrival_date' => $today,
            'departure_date' => now()->addDays(3)->toDateString(),
            'status' => 'CONFIRMED',
        ]);

        // RES-005: Already checked in (arrived yesterday)
        Reservation::create([
            'id' => 'RES-005',
            'hotel_id' => $hotel->id,
            'pms_reservation_id' => 'mews_res_002',
            'pms_resource_id' => 'room-mews-102',
            'guest_name' => 'Jane Smith',
            'arrival_date' => now()->subDay()->toDateString(),
            'departure_date' => now()->addDays(2)->toDateString(),
            'status' => 'STARTED',
        ]);

        // RES-006: Confirmed but room not ready (arrives today, room dirty)
        Reservation::create([
            'id' => 'RES-006',
            'hotel_id' => $hotel->id,
            'pms_reservation_id' => 'mews_res_003',
            'pms_resource_id' => 'room-mews-103',
            'guest_name' => 'Bob Wilson',
            'arrival_date' => $today,
            'departure_date' => now()->addDays(4)->toDateString(),
            'status' => 'CONFIRMED',
        ]);
    }
}
