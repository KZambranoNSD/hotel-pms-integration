<?php

namespace App\Providers;

use App\Services\Stubs\MewsStubs;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;

class MewsApiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('mews.demo_mode')) {
            $this->fakeMewsApi();
        }
    }

    protected function fakeMewsApi(): void
    {
        Http::fake([
            'api.mews-demo.com/api/connector/v1/reservations/getAll/2023-06-06' => function (Request $request) {
                $body = $request->data();
                $reservationIds = $body['ReservationIds'] ?? null;

                return Http::response(MewsStubs::reservations($reservationIds));
            },

            'api.mews-demo.com/api/connector/v1/resources/getAll' => function (Request $request) {
                $body = $request->data();
                $resourceIds = $body['ResourceIds'] ?? null;

                return Http::response(MewsStubs::resources($resourceIds));
            },

            // Mews uses ReservationId (singular) and returns empty object on success
            'api.mews-demo.com/api/connector/v1/reservations/start' => Http::response(MewsStubs::startReservation()),

            // Allow all other Mews API requests to pass through
            'api.mews-demo.com/*' => Http::response([
                'error' => 'This path on the Mews API is not supported by the demo stubs',
            ], 400),
        ]);
    }
}
