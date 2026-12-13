<?php

namespace App\Services;

use App\Contracts\PmsProvider;

class LegacyPmsProvider implements PmsProvider
{
    public function __construct(
        private readonly LegacyPmsApi $legacyApi
    ) {}

    public function checkInGuest(string $pmsReservationId): array
    {
        return $this->legacyApi->checkInGuest($pmsReservationId);
    }
}
