<?php

use App\Services\CheckIn\Rules\EarlyCheckInMustBeAllowed;
use App\Services\CheckIn\Rules\ReservationMustBeReserved;
use App\Services\CheckIn\Rules\RoomMustBeReady;
use App\Services\Legacy\LegacyPmsProvider;
use App\Services\Mews\MewsPmsProvider;

return [

    /*
    |--------------------------------------------------------------------------
    | PMS providers
    |--------------------------------------------------------------------------
    |
    | Maps the value of `hotels.pms_provider` to the class that talks to that
    | PMS. Adding a provider means adding one line here.
    |
    */

    'providers' => [
        'legacy' => LegacyPmsProvider::class,
        'mews' => MewsPmsProvider::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Check-in rules
    |--------------------------------------------------------------------------
    |
    | Evaluated in order before a guest is checked in. Every rule implements
    | App\Contracts\CheckInRule and works on normalised data, never on the
    | raw payload of a PMS.
    |
    */

    'check_in_rules' => [
        ReservationMustBeReserved::class,
        EarlyCheckInMustBeAllowed::class,
        RoomMustBeReady::class,
    ],

];
