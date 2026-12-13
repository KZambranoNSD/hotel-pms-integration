<?php

namespace App\Services\CheckIn;

use App\Contracts\CheckInRule;
use App\Data\CheckInResult;
use App\Exceptions\CheckInValidationException;
use App\Models\Hotel;
use App\Models\Reservation;
use App\Services\PmsProviderResolver;

class CheckInService
{
    /**
     * @param  list<CheckInRule>  $rules  Evaluated in order, the first failure stops the check-in.
     */
    public function __construct(
        private readonly PmsProviderResolver $providers,
        private readonly array $rules,
    ) {}

    /**
     * @throws CheckInValidationException When a rule rejects the check-in
     */
    public function checkIn(Hotel $hotel, Reservation $reservation): CheckInResult
    {
        $provider = $this->providers->resolve($hotel);

        $context = new CheckInContext(
            hotel: $hotel,
            reservation: $provider->getReservation($reservation->pms_reservation_id),
            provider: $provider,
        );

        foreach ($this->rules as $rule) {
            $rule->validate($context);
        }

        return $provider->checkIn($reservation->pms_reservation_id);
    }
}
