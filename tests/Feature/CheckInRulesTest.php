<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Services\Mews\MewsPmsProvider;
use App\Services\Stubs\MewsStubs;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\FakePmsProvider;
use Tests\TestCase;

class CheckInRulesTest extends TestCase
{
    use RefreshDatabase;

    private Hotel $hotel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->hotel = Hotel::where('pms_provider', 'mews')->first();
    }

    private function checkIn(string $reservationId = 'mews-ready')
    {
        return $this->postJson(
            sprintf('/api/hotels/%s/reservations/%s/check-in', $this->hotel->uuid, $reservationId)
        );
    }

    public function test_successful_check_in_returns_the_result_and_updates_the_local_reservation(): void
    {
        $this->checkIn()
            ->assertOk()
            ->assertJsonPath('id', MewsStubs::RESERVATION_READY)
            ->assertJsonPath('status', 'Started')
            ->assertJsonStructure(['id', 'status', 'checked_in_at']);

        $this->assertDatabaseHas('reservations', ['id' => 'mews-ready', 'status' => 'CHECKEDIN']);
    }

    public function test_failed_check_in_leaves_the_local_reservation_untouched(): void
    {
        $this->checkIn('mews-room-dirty')->assertUnprocessable();

        $this->assertDatabaseHas('reservations', ['id' => 'mews-room-dirty', 'status' => 'CONFIRMED']);
    }

    public function test_failure_response_contains_a_machine_readable_reason(): void
    {
        $this->checkIn('mews-in-house')->assertJsonPath('reason', 'reservation_invalid_state');
        $this->checkIn('mews-room-dirty')->assertJsonPath('reason', 'room_not_ready');
    }

    public function test_early_check_in_is_rejected_by_default(): void
    {
        $this->app->instance(MewsPmsProvider::class, FakePmsProvider::with(arrival: '+1 day'));

        $this->checkIn()
            ->assertUnprocessable()
            ->assertJsonPath('reason', 'early_check_in_not_allowed')
            ->assertJsonPath('error', 'Early check-in is not allowed for this hotel.');
    }

    public function test_early_check_in_is_accepted_when_the_hotel_allows_it(): void
    {
        $this->hotel->update(['pms_config' => ['allow_early_check_in' => true]]);
        $this->app->instance(MewsPmsProvider::class, FakePmsProvider::with(arrival: '+1 day'));

        $this->checkIn()->assertOk();
    }

    public function test_the_rule_list_can_be_changed_through_config(): void
    {
        config(['pms.check_in_rules' => []]);

        $this->checkIn('mews-room-dirty')->assertOk();
    }
}
