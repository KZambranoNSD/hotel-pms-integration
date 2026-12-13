<?php

namespace App\Services\Mews;

use Exception;
use Illuminate\Support\Facades\Http;

class MewsApiClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $clientToken,
        private readonly string $accessToken,
        private readonly string $client = 'Hotel PMS Integration 1.0.0',
    ) {}

    public static function fromConfig(): self
    {
        return new self(
            baseUrl: config('mews.base_url'),
            clientToken: config('mews.client_token') ?? '',
            accessToken: config('mews.access_token') ?? '',
        );
    }

    /**
     * @return array{Reservations: array<int, array<string, mixed>>, Cursor: string|null}
     */
    public function getReservations(array $reservationIds): array
    {
        $body = array_merge($this->baseBody(), [
            'ReservationIds' => $reservationIds,
            'Limitation' => ['Count' => count($reservationIds) ?: 1],
        ]);

        $response = Http::post("{$this->baseUrl}/reservations/getAll/2023-06-06", $body);

        if (! $response->successful()) {
            throw new Exception("Mews API error: {$response->body()}");
        }

        $data = $response->json();
        $reservations = $data['Reservations'] ?? [];

        return [
            'Reservations' => $reservations,
            'Cursor' => $data['Cursor'] ?? null,
        ];
    }

    /**
     * @return array{Resources: array<int, array<string, mixed>>, Cursor: string|null}
     */
    public function getResources(array $resourceIds): array
    {
        $body = array_merge($this->baseBody(), [
            'ResourceIds' => $resourceIds,
            'Limitation' => ['Count' => count($resourceIds) ?: 1],
        ]);

        $response = Http::post("{$this->baseUrl}/resources/getAll", $body);

        if (! $response->successful()) {
            throw new Exception("Mews API error: {$response->body()}");
        }

        $data = $response->json();
        $resources = $data['Resources'] ?? [];

        return [
            'Resources' => $resources,
            'Cursor' => $data['Cursor'] ?? null,
        ];
    }

    public function startReservation(string $reservationId): void
    {
        $body = array_merge($this->baseBody(), [
            'ReservationId' => $reservationId,
        ]);

        $response = Http::post("{$this->baseUrl}/reservations/start", $body);

        if (! $response->successful()) {
            throw new Exception("Mews API error: {$response->body()}");
        }
    }

    /**
     * @return array{ClientToken: string, AccessToken: string, Client: string}
     */
    private function baseBody(): array
    {
        return [
            'ClientToken' => $this->clientToken,
            'AccessToken' => $this->accessToken,
            'Client' => $this->client,
        ];
    }
}
