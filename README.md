# Hotel PMS Integration

[![tests](https://github.com/KZambranoNSD/hotel-pms-integration/actions/workflows/tests.yml/badge.svg)](https://github.com/KZambranoNSD/hotel-pms-integration/actions/workflows/tests.yml)
[![lint](https://github.com/KZambranoNSD/hotel-pms-integration/actions/workflows/lint.yml/badge.svg)](https://github.com/KZambranoNSD/hotel-pms-integration/actions/workflows/lint.yml)
![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4)
![Laravel 12](https://img.shields.io/badge/Laravel-12-ff2d20)

A Laravel service that checks hotel guests in through different Property Management Systems (PMS) behind one interface. It ships with a [Mews](https://docs.mews.com/connector-api) adapter and a legacy adapter, and is built so that adding a third PMS or a new business rule is a small, isolated change.

## The problem

A guest check-in looks like a single API call, but it is business logic wrapped around several PMS calls:

1. The reservation must be in a state that allows check-in.
2. The assigned room must be clean and ready.
3. Only then is the check-in executed.

Every PMS has its own vocabulary (`Confirmed` in Mews, `RESERVED` in the legacy system, `Clean` versus `inspected`), and every hotel adds its own policies on top. If the rules live inside each PMS integration, they get duplicated per provider and drift apart. This project keeps the two concerns apart.

## Architecture

```mermaid
flowchart LR
    C[CheckInController] --> S[CheckInService]
    S --> R[PmsProviderResolver]
    R -->|hotel.pms_provider| P{PmsProvider}
    P --> M[MewsPmsProvider]
    P --> L[LegacyPmsProvider]
    S --> Rules[CheckInRule list]
    Rules --> A[ReservationMustBeReserved]
    Rules --> B[EarlyCheckInMustBeAllowed]
    Rules --> D[RoomMustBeReady]
    M --> MC[MewsApiClient]
    L --> LA[LegacyPmsApi]
```

| Layer | Responsibility | Knows about the PMS payload |
|---|---|---|
| `PmsProvider` (contract) | Fetch a reservation, fetch a room, execute a check-in | Yes, this is the only layer that does |
| `Mews*Mapper`, `Legacy*Mapper` | Translate PMS statuses to the shared `ReservationStatus` and `RoomStatus` enums | Yes |
| `PmsReservation`, `PmsRoom`, `CheckInResult` | Normalised, immutable data objects | No |
| `CheckInRule` | One business rule on normalised data | No |
| `CheckInService` | Resolves the provider, runs the rules in order, executes the check-in | No |

Design choices:

- **Providers contain no business rules.** They translate. A rule written once applies to every PMS.
- **Rules are ordered and configurable.** The list lives in [`config/pms.php`](config/pms.php). The first failing rule stops the check-in and its reason is returned to the caller.
- **Lazy room lookup.** `CheckInContext::room()` fetches the room on first use and caches it. If the reservation is already invalid, no room call is made. Several rules that need the room share one call.
- **Hotel specific behaviour through data.** `EarlyCheckInMustBeAllowed` reads `allow_early_check_in` from the hotel's `pms_config` JSON column, so a policy change needs no deploy.
- **Normalised enums.** Unknown PMS states map to `Unknown` and fail closed, so a new Mews state never results in an accidental check-in.
- **Resilient Mews client.** Timeouts, retries on connection errors and 5xx responses only, and one `PmsApiException` for everything else.

## Quick start

Requires PHP 8.4+, Composer and SQLite.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Or with Docker through Laravel Sail: `cp .env.sail .env && ./vendor/bin/sail up -d`.

`MEWS_DEMO_MODE=true` (the default in `.env.example`) answers every Mews request from local stubs in [`MewsStubs`](app/Services/Stubs/MewsStubs.php), so no Mews account is needed. Set it to `false` and fill `MEWS_CLIENT_TOKEN` and `MEWS_ACCESS_TOKEN` to use a real Mews environment.

## API

```
POST /api/hotels/{hotel-uuid}/reservations/{reservation-id}/check-in
```

The hotel is resolved from its `uuid`. `reservation-id` is the internal reservation id, not the PMS id.

```bash
curl -X POST localhost:8000/api/hotels/hotel-mews-demo/reservations/mews-ready/check-in \
  -H 'Accept: application/json'
```

```json
{ "id": "6f0c2b1e-8d4a-4c53-9a17-2e5b7d90a111", "status": "Started", "checked_in_at": "2026-12-13T21:01:49+00:00" }
```

A rejected check-in returns `422` with a readable message and a stable reason code:

```json
{ "error": "Room is not ready for check-in.", "reason": "room_not_ready" }
```

| Reason | Cause |
|---|---|
| `reservation_invalid_state` | The reservation is not in the reserved state (already checked in, cancelled, checked out, pending) |
| `room_not_ready` | No assigned room, room not found, or room not clean and ready |
| `early_check_in_not_allowed` | Arrival is in the future and the hotel does not allow early check-in |
| `not_found` | The PMS does not know the reservation |

An unknown hotel or reservation id returns `404`.

### Seeded data

| Hotel uuid | PMS | Reservation | Scenario |
|---|---|---|---|
| `hotel-legacy-demo` | legacy | `legacy-ready` | Reserved, room inspected, succeeds |
| | | `legacy-in-house` | Already checked in, rejected |
| | | `legacy-room-dirty` | Reserved, room dirty, rejected |
| `hotel-mews-demo` | mews | `mews-ready` | Confirmed, room clean, succeeds |
| | | `mews-in-house` | Started, rejected |
| | | `mews-room-dirty` | Confirmed, room dirty, rejected |

## Extending

### Add a business rule

Implement the contract, then add the class to `check_in_rules` in `config/pms.php`.

```php
class OpenBalanceMustBeSettled implements CheckInRule
{
    public function validate(CheckInContext $context): void
    {
        // $context->hotel, $context->reservation, $context->room()
        throw new CheckInValidationException('The guest has an open balance.', 'open_balance');
    }
}
```

### Add a PMS provider

1. Write an API client for the PMS.
2. Write a status mapper to `ReservationStatus` and `RoomStatus`.
3. Implement `PmsProvider` (`getReservation`, `getRoom`, `checkIn`) and return the normalised data objects.
4. Register it in `config/pms.php` under `providers`, keyed by the `hotels.pms_provider` value.

No controller, service or rule changes. The existing [`LegacyPmsProvider`](app/Services/Legacy/LegacyPmsProvider.php) is the shortest example (about 50 lines).

## Tests

```bash
php artisan test
composer test:lint
```

| Suite | Covers |
|---|---|
| `tests/Unit/CheckIn` | Every rule per status, rule order, short circuit on first failure, single room lookup |
| `tests/Unit/StatusMapperTest` | Mews and legacy state mapping, including unknown states |
| `tests/Unit/MewsApiClientTest` | Credentials in the payload, no retry on 4xx, retry on 5xx |
| `tests/Unit/PmsProviderResolverTest` | Provider resolution and unknown provider |
| `tests/Feature` | End to end check-in per PMS, reason codes, hotel level early check-in policy, local state |

## Known limitations and next steps

- **No idempotency.** A second request for an already checked in reservation is only rejected if the PMS reports the new state. The demo stubs are stateless, so they accept it again. Next step: a lock per reservation and a check on the local status.
- **Time zones.** Arrival dates are compared in UTC. Hotels need a time zone column so "today" means the hotel's today.
- **Time based rules.** Earliest check-in time (for example 14:00) is not modelled yet. It fits as one more rule reading hotel config.
- **Open balance.** Needs a `getFolio` style call on the provider contract plus a rule. The contract is the one place that grows.
- **Authentication.** The endpoint is unauthenticated and the tenant comes from the URL. A real deployment needs per hotel API credentials.
- **Synchronous calls.** Check-in blocks on the PMS. A queued variant with a status endpoint would suit slow PMS APIs.

## License

[MIT](LICENSE)
