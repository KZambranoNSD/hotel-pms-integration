<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Multitenancy\Models\Tenant;

class Hotel extends Tenant
{
    protected $fillable = [
        'uuid',
        'name',
        'pms_provider',
        'pms_config',
    ];

    protected function casts(): array
    {
        return [
            'pms_config' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
