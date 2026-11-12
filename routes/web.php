<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\TrackingEventController;
use Illuminate\Support\Facades\Route;

Route::get('/', function (\Illuminate\Http\Request $request) {
    $trackingNumber = trim((string) $request->input('tracking_number'));
    $trackedShipment = null;
    $hasSearched = false;
    $sampleShipments = collect();

    if (\Illuminate\Support\Facades\Schema::hasTable('shipments')) {
        if ($trackingNumber !== '') {
            $hasSearched = true;
            $trackedShipment = \App\Models\Shipment::with([
                'originLocation',
                'destinationLocation',
                'carrier',
                'trackingEvents' => fn ($q) => $q->orderBy('event_timestamp', 'desc')->orderBy('id', 'desc'),
            ])->where('shipment_number', $trackingNumber)->first();
        }

        $sampleShipments = \App\Models\Shipment::select('shipment_number', 'current_status', 'is_delayed')
            ->latest()
            ->take(4)
            ->get();
    }

    return view('welcome', compact('trackedShipment', 'trackingNumber', 'hasSearched', 'sampleShipments'));
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications (authenticated user's own notifications)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Shipments listing (scoped per role inside controller/policy)
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');

    // Shipment creation, updates, milestone tracking, and exception handling (Admin & Operator only)
    Route::middleware('role:admin,operator')->group(function () {
        Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
        Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
        Route::get('/shipments/{shipment}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit');
        Route::match(['put', 'patch'], '/shipments/{shipment}', [ShipmentController::class, 'update'])->name('shipments.update');

        // Append-only Tracking Events & Exception Logging
        Route::post('/shipments/{shipment}/tracking-events', [TrackingEventController::class, 'store'])->name('shipments.tracking-events.store');
        Route::post('/shipments/{shipment}/exceptions', [ShipmentExceptionController::class, 'store'])->name('shipments.exceptions.store');
        Route::patch('/shipments/{shipment}/exceptions/{exception}', [ShipmentExceptionController::class, 'update'])->name('shipments.exceptions.update');
    });

    // Shipment viewing (Admin, Operator, or owning Customer via Policy)
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');

    // Admin-only Master Data, Shipment Deletion & Audit Logs
    Route::middleware('role:admin')->group(function () {
        Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->name('shipments.destroy');
        Route::resource('carriers', CarrierController::class)->except(['show']);
        Route::resource('locations', LocationController::class)->except(['show']);
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});

require __DIR__.'/auth.php';
