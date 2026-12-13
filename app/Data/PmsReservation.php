<?php

namespace App\Data;

use App\Enums\ReservationStatus;
use Carbon\CarbonInterface;

final readonly class PmsReservation
{
    public function __construct(
        public string $id,
        public ?string $roomId,
        public ReservationStatus $status,
        public CarbonInterface $arrivalDate,
        public CarbonInterface $departureDate,
    ) {}
}
