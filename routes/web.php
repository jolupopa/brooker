<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\VehicleController;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Route::get('dashboard', function () {
    //     return Inertia::render('dashboard');
    // })->name('dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

     // Cliente: crea solicitudes
    Route::middleware('role:cliente')->group(function () {
        Route::resource('shipments', ShipmentController::class);
    });

    // Transportista: ofertas y vehículos
    Route::middleware('role:transportista')->group(function () {
        Route::resource('offers', OfferController::class)->only(['index', 'store', 'show']);
        Route::resource('vehicles', VehicleController::class);
    });

    // Cliente y Transportista: bookings
    Route::middleware('role:cliente,transportista')->group(function () {
        Route::resource('bookings', BookingController::class)->only(['index', 'show', 'update']);
        Route::post('bookings/store/{offer}', [BookingController::class, 'store'])->name('bookings.store');
    });

    // Vehículos
    Route::resource('vehicles', VehicleController::class)->except(['show']);







});

require __DIR__.'/settings.php';
