<?php

namespace App\Enums;

enum RoomStatus: string
{
    case Ready = 'ready';
    case Dirty = 'dirty';
    case OutOfService = 'out_of_service';
    case Unknown = 'unknown';
}
