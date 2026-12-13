<?php

namespace App\Services\Stubs;

class MewsStubs
{
    /**
     * Common fields shared across all stubbed reservations.
     *
     * @see https://docs.mews.com/connector-api/operations/reservations#reservation
     */
    private static function baseReservation(): array
    {
        return [
            'ServiceId' => 'bd26d8db-86da-4f96-9efc-e5a4654a4a94',
            'AccountType' => 'Customer',
            'CreatorProfileId' => '3cd637ef-4728-47f9-8fb1-afb900c9cdcf',
            'UpdaterProfileId' => '3cd637ef-4728-47f9-8fb1-afb900c9cdcf',
            'Origin' => 'Connector',
            'CommanderOrigin' => null,
            'OriginDetails' => null,
            'CancelledUtc' => null,
            'VoucherId' => null,
            'BusinessSegmentId' => null,
            'RateId' => 'ed4b660b-19d0-434b-9360-a4de2ea42eda',
            'CreditCardId' => null,
            'GroupId' => null,
            'RequestedResourceCategoryId' => '773d5e42-de1e-43a0-9ce6-f940faf2303f',
            'AvailabilityBlockId' => null,
            'PartnerCompanyId' => null,
            'TravelAgencyId' => null,
            'AssignedResourceLocked' => false,
            'ChannelNumber' => '',
            'ChannelManagerNumber' => '',
            'CancellationReason' => null,
            'ReleasedUtc' => null,
            'ActualStartUtc' => null,
            'ActualEndUtc' => null,
            'Purpose' => 'Leisure',
            'QrCodeData' => null,
            'PersonCounts' => [
                [
                    'AgeCategoryId' => '1f67644f-052d-4863-acdf-ae1600c60ca0',
                    'Count' => 2,
                ],
            ],
        ];
    }

    public static function allReservations(): array
    {
        $base = self::baseReservation();

        return [
            // mews_res_001: Confirmed, arriving today, room clean — happy path for check-in
            array_merge($base, [
                'Id' => 'mews_res_001',
                'AccountId' => 'fadd5bb6-b428-45d5-94f8-fd0d89fece6d',
                'BookerId' => 'ebd507c5-6bfd-4ca9-96aa-ffed6fa94f72',
                'Number' => '52',
                'State' => 'Confirmed',
                'CreatedUtc' => '2024-01-15T10:00:00Z',
                'UpdatedUtc' => '2024-01-15T10:00:00Z',
                'Options' => [
                    'OwnerCheckedIn' => false,
                    'AllCompanionsCheckedIn' => false,
                    'AnyCompanionCheckedIn' => false,
                    'ConnectorCheckIn' => false,
                ],
                'AssignedResourceId' => 'room-mews-101',
                'StartUtc' => now()->setTime(14, 0)->toIso8601String(),
                'EndUtc' => now()->addDays(3)->setTime(10, 0)->toIso8601String(),
                'ScheduledStartUtc' => now()->setTime(14, 0)->toIso8601String(),
                'ScheduledEndUtc' => now()->addDays(3)->setTime(10, 0)->toIso8601String(),
            ]),

            // mews_res_002: Started (already checked in), arrived yesterday
            array_merge($base, [
                'Id' => 'mews_res_002',
                'AccountId' => 'a1b86072-8fba-4120-8741-0f3200a8f5b1',
                'BookerId' => 'a1b86072-8fba-4120-8741-0f3200a8f5b1',
                'Number' => '53',
                'State' => 'Started',
                'CreatedUtc' => '2024-01-14T09:00:00Z',
                'UpdatedUtc' => now()->subDay()->setTime(15, 30)->toIso8601String(),
                'Options' => [
                    'OwnerCheckedIn' => true,
                    'AllCompanionsCheckedIn' => true,
                    'AnyCompanionCheckedIn' => true,
                    'ConnectorCheckIn' => true,
                ],
                'AssignedResourceId' => 'room-mews-102',
                'StartUtc' => now()->subDay()->setTime(14, 0)->toIso8601String(),
                'EndUtc' => now()->addDays(2)->setTime(10, 0)->toIso8601String(),
                'ScheduledStartUtc' => now()->subDay()->setTime(14, 0)->toIso8601String(),
                'ScheduledEndUtc' => now()->addDays(2)->setTime(10, 0)->toIso8601String(),
                'ActualStartUtc' => now()->subDay()->setTime(15, 30)->toIso8601String(),
            ]),

            // mews_res_003: Confirmed, arriving today, room dirty — check-in should fail
            array_merge($base, [
                'Id' => 'mews_res_003',
                'AccountId' => 'c7e9b08d-2a45-4f31-b8c6-1d4e5f6a7b8c',
                'BookerId' => 'c7e9b08d-2a45-4f31-b8c6-1d4e5f6a7b8c',
                'Number' => '54',
                'State' => 'Confirmed',
                'CreatedUtc' => '2024-01-16T11:00:00Z',
                'UpdatedUtc' => '2024-01-16T11:00:00Z',
                'Options' => [
                    'OwnerCheckedIn' => false,
                    'AllCompanionsCheckedIn' => false,
                    'AnyCompanionCheckedIn' => false,
                    'ConnectorCheckIn' => false,
                ],
                'AssignedResourceId' => 'room-mews-103',
                'StartUtc' => now()->setTime(14, 0)->toIso8601String(),
                'EndUtc' => now()->addDays(4)->setTime(10, 0)->toIso8601String(),
                'ScheduledStartUtc' => now()->setTime(14, 0)->toIso8601String(),
                'ScheduledEndUtc' => now()->addDays(4)->setTime(10, 0)->toIso8601String(),
            ]),
        ];
    }

    public static function reservations(?array $reservationIds = null): array
    {
        $reservations = self::allReservations();

        if ($reservationIds !== null) {
            $reservations = array_values(array_filter(
                $reservations,
                fn (array $reservation) => in_array($reservation['Id'], $reservationIds)
            ));
        }

        return [
            'Reservations' => $reservations,
            'Cursor' => $reservations ? end($reservations)['Id'] : null,
        ];
    }

    /**
     * Based on the Mews Connector API resources/getAll response.
     *
     * @see https://docs.mews.com/connector-api/operations/resources#resource
     */
    public static function allResources(): array
    {
        return [
            [
                'Id' => 'room-mews-101',
                'IsActive' => true,
                'Name' => '101',
                'ParentResourceId' => null,
                'State' => 'Clean',
                'Descriptions' => [],
                'CreatedUtc' => '2023-01-01T00:00:00Z',
                'UpdatedUtc' => '2024-01-10T08:00:00Z',
                'Data' => [
                    'Discriminator' => 'Space',
                    'Value' => [
                        'FloorNumber' => '1',
                        'LocationNotes' => '',
                    ],
                ],
            ],
            [
                'Id' => 'room-mews-102',
                'IsActive' => true,
                'Name' => '102',
                'ParentResourceId' => null,
                'State' => 'Clean',
                'Descriptions' => [],
                'CreatedUtc' => '2023-01-01T00:00:00Z',
                'UpdatedUtc' => '2024-01-10T08:00:00Z',
                'Data' => [
                    'Discriminator' => 'Space',
                    'Value' => [
                        'FloorNumber' => '1',
                        'LocationNotes' => '',
                    ],
                ],
            ],
            [
                'Id' => 'room-mews-103',
                'IsActive' => true,
                'Name' => '103',
                'ParentResourceId' => null,
                'State' => 'Dirty',
                'Descriptions' => [],
                'CreatedUtc' => '2023-01-01T00:00:00Z',
                'UpdatedUtc' => '2024-01-10T08:00:00Z',
                'Data' => [
                    'Discriminator' => 'Space',
                    'Value' => [
                        'FloorNumber' => '1',
                        'LocationNotes' => '',
                    ],
                ],
            ],
        ];
    }

    public static function resources(?array $resourceIds = null): array
    {
        $resources = self::allResources();

        if ($resourceIds !== null) {
            $resources = array_values(array_filter(
                $resources,
                fn (array $resource) => in_array($resource['Id'], $resourceIds)
            ));
        }

        return [
            'Resources' => $resources,
            'Cursor' => $resources ? end($resources)['Id'] : null,
        ];
    }

    public static function startReservation(): array
    {
        // Mews returns an empty object on success
        return [];
    }
}
