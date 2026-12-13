<?php

use App\Http\Controllers\CheckInController;
use App\Http\Middleware\ResolveTenant;
use Illuminate\Support\Facades\Route;

Route::middleware(ResolveTenant::class)->prefix('/hotels/{hotel}')->group(function () {
    Route::post('/reservations/{reservationId}/check-in', [CheckInController::class, 'checkIn']);
});
