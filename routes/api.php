<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarrierApiController;
use App\Http\Controllers\Api\ExceptionApiController;
use App\Http\Controllers\Api\LocationApiController;
use App\Http\Controllers\Api\ShipmentApiController;
use App\Http\Controllers\Api\TrackingApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SaniaTrace REST API Routes (Laravel Sanctum)
|--------------------------------------------------------------------------
|
| Public authentication endpoints and token-protected operational resources.
| All responses are rendered as JSON with strict status codes.
|
*/

// Public Authentication
Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// Protected API Resources (Sanctum Token Auth)
Route::middleware('auth:sanctum')->group(function () {
    // Current User Profile & Token Revocation
    Route::get('/user', [AuthController::class, 'user'])->name('api.user');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    // Shipments Resource
    Route::get('/shipments', [ShipmentApiController::class, 'index'])->name('api.shipments.index');
    Route::post('/shipments', [ShipmentApiController::class, 'store'])->name('api.shipments.store');
    Route::get('/shipments/{shipment}', [ShipmentApiController::class, 'show'])->name('api.shipments.show');
    Route::match(['put', 'patch'], '/shipments/{shipment}', [ShipmentApiController::class, 'update'])->name('api.shipments.update');
    Route::delete('/shipments/{shipment}', [ShipmentApiController::class, 'destroy'])->name('api.shipments.destroy');

    // Tracking Milestones
    Route::get('/shipments/{shipment}/tracking', [TrackingApiController::class, 'index'])->name('api.shipments.tracking.index');
    Route::post('/shipments/{shipment}/tracking', [TrackingApiController::class, 'store'])->name('api.shipments.tracking.store');

    // Shipment Operational Exceptions
    Route::get('/shipments/{shipment}/exceptions', [ExceptionApiController::class, 'index'])->name('api.shipments.exceptions.index');
    Route::post('/shipments/{shipment}/exceptions', [ExceptionApiController::class, 'store'])->name('api.shipments.exceptions.store');
    Route::patch('/exceptions/{exception}', [ExceptionApiController::class, 'update'])->name('api.exceptions.update');

    // Master Data: Carriers
    Route::get('/carriers', [CarrierApiController::class, 'index'])->name('api.carriers.index');
    Route::post('/carriers', [CarrierApiController::class, 'store'])->name('api.carriers.store');

    // Master Data: Locations / Hubs
    Route::get('/locations', [LocationApiController::class, 'index'])->name('api.locations.index');
    Route::post('/locations', [LocationApiController::class, 'store'])->name('api.locations.store');
});
