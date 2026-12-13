<?php

namespace App\Services\CheckIn;

use App\Contracts\PmsProvider;
use App\Data\PmsReservation;
use App\Data\PmsRoom;
use App\Models\Hotel;

class CheckInContext
{
    private ?PmsRoom $room = null;

    public function __construct(
        public readonly Hotel $hotel,
        public readonly PmsReservation $reservation,
        private readonly PmsProvider $provider,
    ) {}

    /**
     * Fetches the assigned room on first use, so rules that never need it cost no PMS call.
     *
     * @throws \App\Exceptions\PmsResourceNotFoundException
     */
    public function room(): ?PmsRoom
    {
        if ($this->reservation->roomId === null) {
            return null;
        }

        return $this->room ??= $this->provider->getRoom($this->reservation->roomId);
    }
}
