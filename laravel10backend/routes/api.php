<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ServiceController;
use App\Http\Controllers\API\MasterController;
use App\Http\Controllers\API\AppointmentController;

/*
|--------------------------------------------------------------------------
| API Routes for Auto Service
|--------------------------------------------------------------------------
*/

Route::apiResource('services', ServiceController::class);
Route::apiResource('masters', MasterController::class);
Route::apiResource('appointments', AppointmentController::class);
Route::prefix('auto-service')->group(function () {
    Route::get('masters/{master}/available-slots/{date}', [AppointmentController::class, 'getAvailableSlots']);
    Route::get('car-history/{carNumber}', [AppointmentController::class, 'getCarHistory']);
    Route::get('today-appointments', [AppointmentController::class, 'getTodayAppointments']);
    Route::get('masters/{master}/stats', [AppointmentController::class, 'getMasterStats']);
});