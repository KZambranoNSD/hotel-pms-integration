<?php

namespace Tests\Feature;

use App\Models\Hotel;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegacyPMSCheckInTest extends TestCase
{
    use RefreshDatabase;

    private Hotel $hotel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->hotel = Hotel::where('pms_provider', 'legacy')->firstOrFail();
    }

    private function checkIn(string $reservationId)
    {
        return $this->postJson(
            sprintf('/api/hotels/%s/reservations/%s/check-in', $this->hotel->uuid, $reservationId)
        );
    }

    public function test_checks_in_a_reserved_guest_with_an_inspected_room(): void
    {
        $this->checkIn('legacy-ready')
            ->assertOk()
            ->assertJsonPath('id', 'LG-7001')
            ->assertJsonPath('status', 'CHECKEDIN');
    }

    public function test_rejects_a_guest_who_is_already_checked_in(): void
    {
        $this->checkIn('legacy-in-house')
            ->assertUnprocessable()
            ->assertJsonPath('error', 'Reservation is not in a valid state for check-in.');
    }

    public function test_rejects_a_guest_when_the_room_is_dirty(): void
    {
        $this->checkIn('legacy-room-dirty')
            ->assertUnprocessable()
            ->assertJsonPath('error', 'Room is not ready for check-in.');
    }

    public function test_returns_not_found_for_an_unknown_reservation(): void
    {
        $this->checkIn('does-not-exist')->assertNotFound();
    }

    public function test_returns_not_found_for_an_unknown_hotel(): void
    {
        $this->postJson('/api/hotels/unknown-hotel/reservations/legacy-ready/check-in')->assertNotFound();
    }
}
