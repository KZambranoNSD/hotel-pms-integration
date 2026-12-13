<?php

namespace App\Providers;

use App\Services\CheckIn\CheckInService;
use App\Services\Mews\MewsApiClient;
use App\Services\PmsProviderResolver;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(MewsApiClient::class, fn () => MewsApiClient::fromConfig());

        $this->app->bind(CheckInService::class, fn ($app) => new CheckInService(
            $app->make(PmsProviderResolver::class),
            array_map(fn (string $rule) => $app->make($rule), config('pms.check_in_rules')),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null
        );
    }
}
