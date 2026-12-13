<?php

namespace App\Services\Mews;

use App\Exceptions\PmsApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class MewsApiClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $clientToken,
        private readonly string $accessToken,
        private readonly string $client = 'Hotel PMS Integration 1.0.0',
        private readonly int $timeoutSeconds = 10,
        private readonly int $retries = 2,
    ) {}

    public static function fromConfig(): self
    {
        return new self(
            baseUrl: config('mews.base_url'),
            clientToken: config('mews.client_token') ?? '',
            accessToken: config('mews.access_token') ?? '',
            timeoutSeconds: (int) config('mews.timeout', 10),
            retries: (int) config('mews.retries', 2),
        );
    }

    /**
     * @param  list<string>  $reservationIds
     * @return array{Reservations: array<int, array<string, mixed>>, Cursor: string|null}
     */
    public function getReservations(array $reservationIds): array
    {
        $data = $this->post('reservations/getAll/2023-06-06', [
            'ReservationIds' => $reservationIds,
            'Limitation' => ['Count' => count($reservationIds) ?: 1],
        ]);

        return [
            'Reservations' => $data['Reservations'] ?? [],
            'Cursor' => $data['Cursor'] ?? null,
        ];
    }

    /**
     * @param  list<string>  $resourceIds
     * @return array{Resources: array<int, array<string, mixed>>, Cursor: string|null}
     */
    public function getResources(array $resourceIds): array
    {
        $data = $this->post('resources/getAll', [
            'ResourceIds' => $resourceIds,
            'Limitation' => ['Count' => count($resourceIds) ?: 1],
        ]);

        return [
            'Resources' => $data['Resources'] ?? [],
            'Cursor' => $data['Cursor'] ?? null,
        ];
    }

    public function startReservation(string $reservationId): void
    {
        $this->post('reservations/start', ['ReservationId' => $reservationId]);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     *
     * @throws PmsApiException
     */
    private function post(string $operation, array $payload): array
    {
        try {
            $response = Http::timeout($this->timeoutSeconds)
                ->retry($this->retries, 200, $this->isRetryable(...))
                ->post("{$this->baseUrl}/{$operation}", array_merge($this->authBody(), $payload));
        } catch (ConnectionException|RequestException $exception) {
            throw new PmsApiException("Mews API error on {$operation}: {$exception->getMessage()}", previous: $exception);
        }

        return $response->json() ?? [];
    }

    private function isRetryable(\Throwable $exception): bool
    {
        return $exception instanceof ConnectionException
            || ($exception instanceof RequestException && $exception->response->serverError());
    }

    /**
     * @return array{ClientToken: string, AccessToken: string, Client: string}
     */
    private function authBody(): array
    {
        return [
            'ClientToken' => $this->clientToken,
            'AccessToken' => $this->accessToken,
            'Client' => $this->client,
        ];
    }
}
