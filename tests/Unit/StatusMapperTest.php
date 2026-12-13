<?php

namespace Tests\Unit;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Services\Legacy\LegacyStatusMapper;
use App\Services\Mews\MewsStatusMapper;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StatusMapperTest extends TestCase
{
    #[DataProvider('mewsReservationStates')]
    public function test_maps_mews_reservation_states(string $state, ReservationStatus $expected): void
    {
        $this->assertSame($expected, MewsStatusMapper::reservationStatus($state));
    }

    /**
     * @return array<string, array{string, ReservationStatus}>
     */
    public static function mewsReservationStates(): array
    {
        return [
            'enquired' => ['Enquired', ReservationStatus::Pending],
            'requested' => ['Requested', ReservationStatus::Pending],
            'optional' => ['Optional', ReservationStatus::Pending],
            'confirmed' => ['Confirmed', ReservationStatus::Reserved],
            'started' => ['Started', ReservationStatus::CheckedIn],
            'processed' => ['Processed', ReservationStatus::CheckedOut],
            'canceled' => ['Canceled', ReservationStatus::Cancelled],
            'unexpected' => ['Something', ReservationStatus::Unknown],
        ];
    }

    #[DataProvider('mewsResourceStates')]
    public function test_maps_mews_resource_states(string $state, RoomStatus $expected): void
    {
        $this->assertSame($expected, MewsStatusMapper::roomStatus($state));
    }

    /**
     * @return array<string, array{string, RoomStatus}>
     */
    public static function mewsResourceStates(): array
    {
        return [
            'clean' => ['Clean', RoomStatus::Ready],
            'inspected' => ['Inspected', RoomStatus::Ready],
            'dirty' => ['Dirty', RoomStatus::Dirty],
            'out of service' => ['OutOfService', RoomStatus::OutOfService],
            'out of order' => ['OutOfOrder', RoomStatus::OutOfService],
            'unexpected' => ['Something', RoomStatus::Unknown],
        ];
    }

    #[DataProvider('legacyReservationStates')]
    public function test_maps_legacy_reservation_states(string $state, ReservationStatus $expected): void
    {
        $this->assertSame($expected, LegacyStatusMapper::reservationStatus($state));
    }

    /**
     * @return array<string, array{string, ReservationStatus}>
     */
    public static function legacyReservationStates(): array
    {
        return [
            'reserved' => ['RESERVED', ReservationStatus::Reserved],
            'checked in' => ['CHECKEDIN', ReservationStatus::CheckedIn],
            'checked out' => ['CHECKEDOUT', ReservationStatus::CheckedOut],
            'cancelled' => ['CANCELLED', ReservationStatus::Cancelled],
            'unexpected' => ['???', ReservationStatus::Unknown],
        ];
    }

    #[DataProvider('legacyRoomStates')]
    public function test_maps_legacy_room_states(string $state, RoomStatus $expected): void
    {
        $this->assertSame($expected, LegacyStatusMapper::roomStatus($state));
    }

    /**
     * @return array<string, array{string, RoomStatus}>
     */
    public static function legacyRoomStates(): array
    {
        return [
            'inspected' => ['inspected', RoomStatus::Ready],
            'dirty' => ['dirty', RoomStatus::Dirty],
            'out of service' => ['out_of_service', RoomStatus::OutOfService],
            'unexpected' => ['???', RoomStatus::Unknown],
        ];
    }
}
