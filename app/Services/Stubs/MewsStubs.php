<?php

namespace App\Services\Stubs;

use Carbon\CarbonInterface;

/**
 * Canned responses for the Mews Connector API, used in demo mode and tests.
 *
 * Only the fields this project reads are modelled. Their names and value
 * formats follow the public Connector API documentation.
 *
 * @see https://docs.mews.com/connector-api/operations/reservations
 * @see https://docs.mews.com/connector-api/operations/resources
 */
class MewsStubs
{
    public const string RESERVATION_READY = '6f0c2b1e-8d4a-4c53-9a17-2e5b7d90a111';

    public const string RESERVATION_IN_HOUSE = '6f0c2b1e-8d4a-4c53-9a17-2e5b7d90a222';

    public const string RESERVATION_ROOM_DIRTY = '6f0c2b1e-8d4a-4c53-9a17-2e5b7d90a333';

    public const string ROOM_CLEAN = '0b7e5a42-31c9-4f08-b6d2-91a4c8e5f101';

    public const string ROOM_INSPECTED = '0b7e5a42-31c9-4f08-b6d2-91a4c8e5f102';

    public const string ROOM_DIRTY = '0b7e5a42-31c9-4f08-b6d2-91a4c8e5f103';

    /**
     * @return list<array<string, mixed>>
     */
    public static function allReservations(): array
    {
        return [
            self::reservation(self::RESERVATION_READY, '2101', 'Confirmed', self::ROOM_CLEAN, now(), now()->addDays(3)),
            self::reservation(self::RESERVATION_IN_HOUSE, '2102', 'Started', self::ROOM_INSPECTED, now()->subDay(), now()->addDays(2)),
            self::reservation(self::RESERVATION_ROOM_DIRTY, '2103', 'Confirmed', self::ROOM_DIRTY, now(), now()->addDays(4)),
        ];
    }

    /**
     * @param  list<string>|null  $reservationIds
     * @return array{Reservations: list<array<string, mixed>>, Cursor: string|null}
     */
    public static function reservations(?array $reservationIds = null): array
    {
        $reservations = self::filterById(self::allReservations(), $reservationIds);

        return [
            'Reservations' => $reservations,
            'Cursor' => $reservations === [] ? null : end($reservations)['Id'],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function allResources(): array
    {
        return [
            self::resource(self::ROOM_CLEAN, '201', 'Clean'),
            self::resource(self::ROOM_INSPECTED, '202', 'Inspected'),
            self::resource(self::ROOM_DIRTY, '203', 'Dirty'),
        ];
    }

    /**
     * @param  list<string>|null  $resourceIds
     * @return array{Resources: list<array<string, mixed>>, Cursor: string|null}
     */
    public static function resources(?array $resourceIds = null): array
    {
        $resources = self::filterById(self::allResources(), $resourceIds);

        return [
            'Resources' => $resources,
            'Cursor' => $resources === [] ? null : end($resources)['Id'],
        ];
    }

    /**
     * Mews answers a successful reservations/start with an empty object.
     *
     * @return array<string, never>
     */
    public static function startReservation(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    private static function reservation(
        string $id,
        string $number,
        string $state,
        string $resourceId,
        CarbonInterface $arrival,
        CarbonInterface $departure,
    ): array {
        $start = $arrival->setTime(14, 0)->toIso8601String();
        $end = $departure->setTime(11, 0)->toIso8601String();
        $isStarted = $state === 'Started';

        return [
            'Id' => $id,
            'Number' => $number,
            'State' => $state,
            'Origin' => 'Connector',
            'AssignedResourceId' => $resourceId,
            'ScheduledStartUtc' => $start,
            'ScheduledEndUtc' => $end,
            'StartUtc' => $start,
            'EndUtc' => $end,
            'ActualStartUtc' => $isStarted ? $start : null,
            'ActualEndUtc' => null,
            'CancelledUtc' => null,
            'Options' => [
                'OwnerCheckedIn' => $isStarted,
                'AllCompanionsCheckedIn' => $isStarted,
                'AnyCompanionCheckedIn' => $isStarted,
                'ConnectorCheckIn' => $isStarted,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function resource(string $id, string $name, string $state): array
    {
        return [
            'Id' => $id,
            'Name' => $name,
            'State' => $state,
            'IsActive' => true,
            'ParentResourceId' => null,
            'Data' => [
                'Discriminator' => 'Space',
                'Value' => ['FloorNumber' => substr($name, 0, 1)],
            ],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @param  list<string>|null  $ids
     * @return list<array<string, mixed>>
     */
    private static function filterById(array $items, ?array $ids): array
    {
        if ($ids === null) {
            return $items;
        }

        return array_values(array_filter($items, fn (array $item) => in_array($item['Id'], $ids, true)));
    }
}
