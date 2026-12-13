<?php

namespace Tests\Unit;

use App\Exceptions\PmsApiException;
use App\Services\Mews\MewsApiClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MewsApiClientTest extends TestCase
{
    private function client(): MewsApiClient
    {
        return new MewsApiClient('https://mews.test/api', 'client-token', 'access-token', retries: 2);
    }

    public function test_sends_credentials_and_payload(): void
    {
        Http::fake(['mews.test/*' => Http::response(['Reservations' => [], 'Cursor' => null])]);

        $this->client()->getReservations(['res-1']);

        Http::assertSent(fn ($request) => $request->url() === 'https://mews.test/api/reservations/getAll/2023-06-06'
            && $request['ClientToken'] === 'client-token'
            && $request['AccessToken'] === 'access-token'
            && $request['ReservationIds'] === ['res-1']);
    }

    public function test_client_errors_are_not_retried(): void
    {
        Http::fake(['mews.test/*' => Http::response(['Message' => 'Bad request'], 400)]);

        try {
            $this->client()->startReservation('res-1');
            $this->fail('Expected a PmsApiException.');
        } catch (PmsApiException) {
            Http::assertSentCount(1);
        }
    }

    public function test_server_errors_are_retried_and_can_recover(): void
    {
        Http::fake(['mews.test/*' => Http::sequence()
            ->push(['Message' => 'Down'], 503)
            ->push([], 200)]);

        $this->client()->startReservation('res-1');

        Http::assertSentCount(2);
    }

    public function test_persistent_server_errors_throw_a_pms_exception(): void
    {
        Http::fake(['mews.test/*' => Http::response(['Message' => 'Down'], 503)]);

        $this->expectException(PmsApiException::class);

        $this->client()->getResources(['room-1']);
    }
}
