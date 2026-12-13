<?php

namespace App\Services;

use App\Contracts\PmsProvider;
use App\Models\Hotel;
use InvalidArgumentException;

class PmsProviderResolver
{
    public function resolve(Hotel $hotel): PmsProvider
    {
        $providerClass = config("pms.providers.{$hotel->pms_provider}");

        if ($providerClass === null) {
            throw new InvalidArgumentException("Unknown PMS provider: {$hotel->pms_provider}");
        }

        return app($providerClass);
    }
}
