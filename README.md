# Drop.in — PMS Integration Assignment

A minimal Laravel project for the Drop.in Founding Full-Stack Engineer take-home assignment. See [`ASSIGNMENT.md`](ASSIGNMENT.md) for the full brief.

---

## Prerequisites

**Option A — Docker (recommended):**
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running

**Option B — Local:**
- PHP 8.2+
- Composer
- MySQL 8.x

Optional (not required for running test suite)
- Node.js 18+ & npm

---

## Getting Started with Laravel Sail

[Laravel Sail](https://laravel.com/docs/sail) provides a Docker-based dev environment — no local PHP, Composer, or MySQL needed.

```bash
# 1. Clone the repo
git clone <repo-url> && cd di-mews-integration-assignment

# 2. Copy the Sail-ready environment file
cp .env.sail .env

# 3. Install Composer dependencies (one-time bootstrap before Sail is available)
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php85-composer:latest \
    composer install --ignore-platform-reqs

# 4. Start the containers
./vendor/bin/sail up -d

# 5. Generate the application key
./vendor/bin/sail artisan key:generate

# 6. Run migrations and seed the database
./vendor/bin/sail artisan migrate --seed

# 7. Install frontend dependencies and build assets
./vendor/bin/sail npm install
./vendor/bin/sail npm run build

# 8. Visit the application
open http://localhost
```

### Port conflicts

If ports are already in use on your machine, edit your `.env` file:

| Variable                         | Default | Description              |
|----------------------------------|---------|--------------------------|
| `APP_PORT`                       | `80`    | Laravel app              |
| `VITE_PORT`                      | `5173`  | Vite dev server          |
| `FORWARD_DB_PORT`                | `3306`  | MySQL                    |
| `FORWARD_REDIS_PORT`             | `6379`  | Redis                    |

After changing ports, restart Sail: `./vendor/bin/sail down && ./vendor/bin/sail up -d`

---

## Getting Started locally (without Docker)

```bash
# 1. Clone the repo
git clone <repo-url> && cd di-mews-integration-assignment

# 2. Copy the environment file
cp .env.example .env

# 3. Update .env with your local database credentials
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=laravel
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. Install PHP dependencies
composer install

# 5. Generate the application key
php artisan key:generate

# 6. Run migrations and seed the database
php artisan migrate --seed
```

**Optionally** (frontend + dev server):

```bash
# 7. Install frontend dependencies and build assets
npm install
npm run build

# 8. Start the dev server (app + queue + logs + Vite)
composer run dev

# 9. Visit the application
open http://localhost:8000
```

---

## Running Tests

```bash
# Sail
./vendor/bin/sail artisan test                                              # all tests
./vendor/bin/sail artisan test --compact tests/Feature/LegacyPMSCheckInTest.php      # Legacy
./vendor/bin/sail artisan test --compact tests/Feature/MewsPMSCheckInTest.php        # Mews
./vendor/bin/sail artisan test --compact --filter=test_successful_check_in  # specific test

# Local
php artisan test
php artisan test --compact tests/Feature/LegacyPMSCheckInTest.php
php artisan test --compact tests/Feature/MewsPMSCheckInTest.php
php artisan test --compact --filter=test_successful_check_in
```

Tests use SQLite in-memory (configured in `phpunit.xml` with `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`) and the `RefreshDatabase` trait — no MySQL required to run tests.

---

## Code Style

This project uses [Laravel Pint](https://laravel.com/docs/pint) for code formatting:

```bash
# Sail
./vendor/bin/sail bin pint

# Local
vendor/bin/pint
```

---

## API Endpoint

| Method | URL                                                          | Description      |
|--------|--------------------------------------------------------------|------------------|
| POST   | `/api/hotels/{hotel:uuid}/reservations/{reservationId}/check-in` | Check in a guest |

The hotel is resolved via its `uuid` from the URL path. The `{reservationId}` is the Drop.in internal reservation ID (a string, e.g. `RES-001`) — not the PMS-specific reservation ID.

### Seeded hotels

| UUID                | Name                  | PMS Provider |
|---------------------|-----------------------|--------------|
| `hotel-legacy-001`  | Drop.in Legacy Hotel  | `legacy`     |
| `hotel-mews-001`    | Drop.in Mews Hotel    | `mews`       |

Each hotel has 3 seeded reservations with matching test scenarios. Note that the internal `id` is a string and differs from the `pms_reservation_id` — the PMS-specific identifier used when communicating with the external PMS API.

### Legacy hotel reservations

| ID        | PMS Reservation ID | Guest      | PMS Room  | Status     | Room State |
|-----------|--------------------|------------|-----------|------------|------------|
| `RES-001` | `RES-001`          | John Doe   | `RM-101`  | Reserved   | Inspected  |
| `RES-002` | `RES-002`          | Jane Smith | `RM-102`  | CheckedIn  | Inspected  |
| `RES-003` | `RES-003`          | Bob Wilson | `RM-103`  | Reserved   | Dirty      |

### Mews hotel reservations

| ID        | PMS Reservation ID | Guest      | PMS Room         | Status    | Room State |
|-----------|--------------------|------------|------------------|-----------|------------|
| `RES-004` | `mews_res_001`     | John Doe   | `room-mews-101`  | Confirmed | Clean      |
| `RES-005` | `mews_res_002`     | Jane Smith | `room-mews-102`  | Started   | Clean      |
| `RES-006` | `mews_res_003`     | Bob Wilson | `room-mews-103`  | Confirmed | Dirty      |

---

## How the Mews API is Stubbed

The Mews Connector API is **fully stubbed** in this project — no real API calls are made and no credentials are needed.

### How it works

1. **`MewsApiServiceProvider`** (`app/Providers/MewsApiServiceProvider.php`) registers in `bootstrap/providers.php` and calls `Http::fake()` on boot. This intercepts all HTTP requests to `api.mews-demo.com` and returns stubbed responses.

2. **`MewsStubs`** (`app/Services/Stubs/MewsStubs.php`) contains the fake response data. The response shapes match the real [Mews Connector API](https://docs.mews.com/connector-api) so your implementation can be modelled after the real docs.

3. **Configuration** lives in `config/mews.php` and reads from environment variables (`MEWS_API_URL`, `MEWS_CLIENT_TOKEN`, `MEWS_ACCESS_TOKEN`). The tokens are intentionally blank.

### Stubbed endpoints

| Endpoint               | Method | Description                                                                 |
|------------------------|--------|-----------------------------------------------------------------------------|
| `reservations/getAll/2023-06-06`  | POST   | Accepts optional `ReservationIds` array. Returns full reservation objects (key fields: `Id`, `State`, `AccountId`, `AssignedResourceId`). |
| `resources/getAll`     | POST   | Accepts optional `ResourceIds` array. Returns resource objects with `Id`, `Name`, `State`, `Data`, etc.                                   |
| `reservations/start`   | POST   | Checks in a guest. Returns empty object `{}` on success.                    |

Any request to an unsupported Mews path returns a `400` with an error message.

### Stubbed Mews test data

| Reservation ID   | State       | Assigned Room    | Room State |
|------------------|-------------|------------------|------------|
| `mews_res_001`   | `Confirmed` | `room-mews-101`  | `Clean`    |
| `mews_res_002`   | `Started`   | `room-mews-102`  | `Clean`    |
| `mews_res_003`   | `Confirmed` | `room-mews-103`  | `Dirty`    |

**Mews state mapping (for reference):**
- Reservation `Confirmed` = not yet checked in (equivalent to "Reserved")
- Reservation `Started` = already checked in
- Room `Clean` = ready for guest (equivalent to "Inspected")
- Room `Dirty` = not ready

---

## Implementation Approach

### Architecture

The check-in flow uses a **provider abstraction** to support multiple PMS backends:

1. **`PmsProvider`** (contract) — Defines `checkInGuest(string $pmsReservationId): array`. Each PMS implements this interface.
2. **`PmsProviderResolver`** — Resolves the correct provider from `Hotel::current()->pms_provider` (`legacy` or `mews`).
3. **`CheckInController`** — Injects the resolver, resolves the provider for the current hotel, and delegates to `checkInGuest`.

Flow: Controller → Resolver → Provider (Legacy or Mews) → PMS API.

### Design Decisions

- **Normalized local status**: Both providers update the local `Reservation.status` to `CHECKEDIN` on success, regardless of PMS-specific terminology (Legacy uses `CHECKEDIN`, Mews uses `Started`).
- **Aligned error messages**: Validation failures use the same messages for both providers (`"Reservation is not in a valid state for check-in."` and `"Room is not ready for check-in."`) so clients get consistent feedback.
- **Thin providers**: Legacy wraps the existing `LegacyPmsApi`; Mews uses a dedicated `MewsApiClient` for HTTP calls and `MewsPmsProvider` for the check-in flow.

### Adding Provider Three and Four

1. Implement `PmsProvider` (e.g. `BookingEnginePmsProvider`).
2. Add the provider class to the map in `PmsProviderResolver`.
3. Add tests mirroring `LegacyPMSCheckInTest` / `MewsPMSCheckInTest`.

### Trade-offs and Possible Improvements

- **DTOs**: Responses from `checkInGuest` are plain arrays; DTOs would improve type safety.
- **Validation rules**: Open balance, early check-in eligibility, and time-based rules live inside each provider today; a shared validator layer could standardize rules across providers.
- **Retries**: No retry logic for transient Mews API failures; adding retries with exponential backoff would improve resilience.
- **Hotel-specific config**: `Hotel::pms_config` is available for per-property tokens or URLs but not used yet.

---

## Project Structure

Key files relevant to the assignment:

| File                                          | Description                                          |
|-----------------------------------------------|------------------------------------------------------|
| `app/Models/Hotel.php`                        | Hotel/tenant model with `uuid` and `pms_provider`. Uses [Spatie Multitenancy](https://spatie.be/docs/laravel-multitenancy) — `makeCurrent()` sets the active tenant, `Hotel::current()` retrieves it. |
| `app/Models/Reservation.php`                  | Reservation model                                    |
| `app/Http/Controllers/CheckInController.php`  | Check-in controller; resolves PMS provider from hotel and delegates check-in |
| `app/Contracts/PmsProvider.php`               | Contract for PMS check-in; implemented by Legacy and Mews |
| `app/Services/PmsProviderResolver.php`        | Resolves provider by `Hotel::pms_provider`           |
| `app/Services/LegacyPmsProvider.php`          | Wraps LegacyPmsApi; implements PmsProvider           |
| `app/Services/LegacyPmsApi.php`               | Legacy PMS service with hardcoded mock data          |
| `app/Services/MewsPmsProvider.php`            | Mews check-in flow; implements PmsProvider           |
| `app/Services/Mews/MewsApiClient.php`         | HTTP client for Mews Connector API                   |
| `app/Services/Stubs/MewsStubs.php`            | Mews API stub response data                          |
| `app/Providers/MewsApiServiceProvider.php`    | Registers `Http::fake()` for Mews endpoints          |
| `config/mews.php`                             | Mews API configuration (URL, tokens)                 |
| `database/seeders/DatabaseSeeder.php`         | Seeds 2 hotels (legacy + mews) with 3 reservations each |
| `tests/Feature/LegacyPMSCheckInTest.php`      | Legacy check-in tests                                |
| `tests/Feature/MewsPMSCheckInTest.php`        | Mews check-in tests                                  |
| `routes/api.php`                              | API route definitions                                |
