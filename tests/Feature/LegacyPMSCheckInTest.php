<?php

/**
 * Check-in flow tests for the Legacy PMS provider.
 *
 * When implementing the Mews provider, consider how you would test
 * the same scenarios against a different PMS.
 */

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

        $this->hotel = Hotel::where('pms_provider', 'legacy')->first();
    }

    public function test_successful_check_in(): void
    {
        // RES-001: reserved + room inspected = should succeed
        $response = $this->postJson(
            sprintf('/api/hotels/%s/reservations/%s/check-in', $this->hotel->uuid, 'RES-001')
        );

        $response->assertOk();
    }

    public function test_check_in_fails_when_reservation_already_checked_in(): void
    {
        // RES-002: already checked in = should fail
        $response = $this->postJson(
            sprintf('/api/hotels/%s/reservations/%s/check-in', $this->hotel->uuid, 'RES-002')
        );

        $response->assertUnprocessable();
        $response->assertJsonPath('error', 'Reservation is not in a valid state for check-in.');
    }

    public function test_check_in_fails_when_room_not_inspected(): void
    {
        // RES-003: reserved but room dirty = should fail
        $response = $this->postJson(
            sprintf('/api/hotels/%s/reservations/%s/check-in', $this->hotel->uuid, 'RES-003')
        );

        $response->assertUnprocessable();
        $response->assertJsonPath('error', 'Room is not ready for check-in.');
    }

    public function test_check_in_fails_for_unknown_reservation(): void
    {
        // Non-existent reservation = should fail
        $response = $this->postJson(
            sprintf('/api/hotels/%s/reservations/%s/check-in', $this->hotel->uuid, 'UNKNOWN-RES')
        );

        $response->assertNotFound();
    }

    public function test_check_in_fails_for_unknown_hotel(): void
    {
        $response = $this->postJson('/api/hotels/non-existent-uuid/reservations/1/check-in');

        $response->assertNotFound();
    }
}
