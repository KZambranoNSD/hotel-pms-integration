<?php

namespace Tests\Unit\CheckIn;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Exceptions\CheckInValidationException;
use App\Models\Hotel;
use App\Services\CheckIn\CheckInContext;
use App\Services\CheckIn\Rules\EarlyCheckInMustBeAllowed;
use App\Services\CheckIn\Rules\ReservationMustBeReserved;
use App\Services\CheckIn\Rules\RoomMustBeReady;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\FakePmsProvider;
use Tests\TestCase;

class CheckInRulesTest extends TestCase
{
    private function context(FakePmsProvider $provider, array $pmsConfig = []): CheckInContext
    {
        $hotel = new Hotel(['pms_provider' => 'fake', 'pms_config' => $pmsConfig]);

        return new CheckInContext($hotel, $provider->reservation, $provider);
    }

    public function test_reserved_reservation_passes(): void
    {
        (new ReservationMustBeReserved)->validate($this->context(FakePmsProvider::with()));

        $this->addToAssertionCount(1);
    }

    #[DataProvider('invalidReservationStatuses')]
    public function test_other_reservation_statuses_are_rejected(ReservationStatus $status): void
    {
        $this->expectException(CheckInValidationException::class);
        $this->expectExceptionMessage('Reservation is not in a valid state for check-in.');

        (new ReservationMustBeReserved)->validate($this->context(FakePmsProvider::with($status)));
    }

    /**
     * @return array<string, array{ReservationStatus}>
     */
    public static function invalidReservationStatuses(): array
    {
        return [
            'pending' => [ReservationStatus::Pending],
            'checked in' => [ReservationStatus::CheckedIn],
            'checked out' => [ReservationStatus::CheckedOut],
            'cancelled' => [ReservationStatus::Cancelled],
            'unknown' => [ReservationStatus::Unknown],
        ];
    }

    public function test_ready_room_passes(): void
    {
        (new RoomMustBeReady)->validate($this->context(FakePmsProvider::with()));

        $this->addToAssertionCount(1);
    }

    #[DataProvider('notReadyRoomStatuses')]
    public function test_rooms_that_are_not_ready_are_rejected(RoomStatus $status): void
    {
        $this->expectException(CheckInValidationException::class);
        $this->expectExceptionMessage('Room is not ready for check-in.');

        (new RoomMustBeReady)->validate($this->context(FakePmsProvider::with(roomStatus: $status)));
    }

    /**
     * @return array<string, array{RoomStatus}>
     */
    public static function notReadyRoomStatuses(): array
    {
        return [
            'dirty' => [RoomStatus::Dirty],
            'out of service' => [RoomStatus::OutOfService],
            'unknown' => [RoomStatus::Unknown],
        ];
    }

    public function test_reservation_without_assigned_room_is_rejected(): void
    {
        $provider = FakePmsProvider::with(roomId: null);

        $this->expectException(CheckInValidationException::class);
        $this->expectExceptionMessage('Room is not ready for check-in.');

        try {
            (new RoomMustBeReady)->validate($this->context($provider));
        } finally {
            $this->assertSame(0, $provider->roomLookups);
        }
    }

    public function test_arrival_today_passes_the_early_check_in_rule(): void
    {
        (new EarlyCheckInMustBeAllowed)->validate($this->context(FakePmsProvider::with(arrival: 'today')));

        $this->addToAssertionCount(1);
    }

    public function test_future_arrival_is_rejected_by_default(): void
    {
        $this->expectException(CheckInValidationException::class);
        $this->expectExceptionMessage('Early check-in is not allowed for this hotel.');

        (new EarlyCheckInMustBeAllowed)->validate($this->context(FakePmsProvider::with(arrival: '+1 day')));
    }

    public function test_future_arrival_passes_when_the_hotel_allows_early_check_in(): void
    {
        $context = $this->context(FakePmsProvider::with(arrival: '+1 day'), ['allow_early_check_in' => true]);

        (new EarlyCheckInMustBeAllowed)->validate($context);

        $this->addToAssertionCount(1);
    }
}
