<?php

namespace Tests\Unit;

use App\Models\Hotel;
use App\Services\Legacy\LegacyPmsProvider;
use App\Services\Mews\MewsPmsProvider;
use App\Services\PmsProviderResolver;
use InvalidArgumentException;
use Tests\TestCase;

class PmsProviderResolverTest extends TestCase
{
    public function test_resolves_the_provider_configured_on_the_hotel(): void
    {
        $resolver = new PmsProviderResolver;

        $this->assertInstanceOf(LegacyPmsProvider::class, $resolver->resolve(new Hotel(['pms_provider' => 'legacy'])));
        $this->assertInstanceOf(MewsPmsProvider::class, $resolver->resolve(new Hotel(['pms_provider' => 'mews'])));
    }

    public function test_resolves_providers_added_through_config(): void
    {
        config(['pms.providers.custom' => LegacyPmsProvider::class]);

        $this->assertInstanceOf(
            LegacyPmsProvider::class,
            (new PmsProviderResolver)->resolve(new Hotel(['pms_provider' => 'custom']))
        );
    }

    public function test_unknown_provider_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown PMS provider: opera');

        (new PmsProviderResolver)->resolve(new Hotel(['pms_provider' => 'opera']));
    }
}
