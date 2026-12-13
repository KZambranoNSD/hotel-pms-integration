<?php

namespace Tests\Unit\CheckIn;

use App\Contracts\CheckInRule;
use App\Enums\ReservationStatus;
use App\Exceptions\CheckInValidationException;
use App\Models\Hotel;
use App\Models\Reservation;
use App\Services\CheckIn\CheckInContext;
use App\Services\CheckIn\CheckInService;
use App\Services\CheckIn\Rules\ReservationMustBeReserved;
use App\Services\CheckIn\Rules\RoomMustBeReady;
use App\Services\PmsProviderResolver;
use Mockery;
use Tests\Support\FakePmsProvider;
use Tests\TestCase;

class CheckInServiceTest extends TestCase
{
    private function service(FakePmsProvider $provider, array $rules): CheckInService
    {
        $resolver = Mockery::mock(PmsProviderResolver::class);
        $resolver->shouldReceive('resolve')->andReturn($provider);

        return new CheckInService($resolver, $rules);
    }

    private function reservation(): Reservation
    {
        return new Reservation(['pms_reservation_id' => 'res-1']);
    }

    public function test_checks_in_when_every_rule_passes(): void
    {
        $provider = FakePmsProvider::with();

        $result = $this->service($provider, [new ReservationMustBeReserved, new RoomMustBeReady])
            ->checkIn(new Hotel(['pms_provider' => 'fake']), $this->reservation());

        $this->assertTrue($provider->checkedIn);
        $this->assertSame('res-1', $result->id);
    }

    public function test_does_not_check_in_when_a_rule_fails(): void
    {
        $provider = FakePmsProvider::with(ReservationStatus::CheckedIn);

        try {
            $this->service($provider, [new ReservationMustBeReserved])
                ->checkIn(new Hotel(['pms_provider' => 'fake']), $this->reservation());
            $this->fail('Expected a validation exception.');
        } catch (CheckInValidationException $exception) {
            $this->assertSame('reservation_invalid_state', $exception->reason);
        }

        $this->assertFalse($provider->checkedIn);
    }

    public function test_stops_at_the_first_failing_rule_and_skips_the_room_lookup(): void
    {
        $provider = FakePmsProvider::with(ReservationStatus::Cancelled);

        try {
            $this->service($provider, [new ReservationMustBeReserved, new RoomMustBeReady])
                ->checkIn(new Hotel(['pms_provider' => 'fake']), $this->reservation());
        } catch (CheckInValidationException) {
        }

        $this->assertSame(0, $provider->roomLookups);
    }

    public function test_rules_run_in_the_configured_order(): void
    {
        $calls = [];
        $makeRule = function (string $name) use (&$calls): CheckInRule {
            return new class($name, $calls) implements CheckInRule
            {
                public function __construct(private string $name, private array &$calls) {}

                public function validate(CheckInContext $context): void
                {
                    $this->calls[] = $this->name;
                }
            };
        };

        $this->service(FakePmsProvider::with(), [$makeRule('first'), $makeRule('second'), $makeRule('third')])
            ->checkIn(new Hotel(['pms_provider' => 'fake']), $this->reservation());

        $this->assertSame(['first', 'second', 'third'], $calls);
    }

    public function test_the_room_is_fetched_once_for_multiple_rules(): void
    {
        $provider = FakePmsProvider::with();

        $this->service($provider, [new RoomMustBeReady, new RoomMustBeReady])
            ->checkIn(new Hotel(['pms_provider' => 'fake']), $this->reservation());

        $this->assertSame(1, $provider->roomLookups);
    }
}
