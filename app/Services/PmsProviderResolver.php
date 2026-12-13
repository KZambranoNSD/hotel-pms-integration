<?php

namespace App\Services;

use App\Contracts\PmsProvider;
use App\Models\Hotel;
use InvalidArgumentException;

class PmsProviderResolver
{
    /**
     * @param  array<string, class-string<PmsProvider>>  $providers
     */
    public function __construct(
        private readonly array $providers = [
            'legacy' => LegacyPmsProvider::class,
            'mews' => MewsPmsProvider::class,
        ]
    ) {}

    public function resolve(Hotel $hotel): PmsProvider
    {
        $provider = $hotel->pms_provider;

        if (! isset($this->providers[$provider])) {
            throw new InvalidArgumentException("Unknown PMS provider: {$provider}");
        }

        return app($this->providers[$provider]);
    }
}
