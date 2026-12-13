<?php

namespace App\Data;

use App\Enums\RoomStatus;

final readonly class PmsRoom
{
    public function __construct(
        public string $id,
        public string $name,
        public RoomStatus $status,
    ) {}
}
