<?php

use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AccommodationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AccommodationController as AdminAccommodationController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', [PageController::class, 'home'])
    ->name('home');

Route::get('/about', [PageController::class, 'about'])
    ->name('about');

Route::get('/accommodations', [AccommodationController::class, 'index'])
    ->name('accommodations.index');

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact.create');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// Reservation request routes
Route::get('/accommodations/{accommodation}/reserve',
    [ReservationController::class, 'create'])
    ->name('reservations.create');

Route::post('/accommodations/{accommodation}/reserve',
    [ReservationController::class, 'store'])
    ->name('reservations.store');

// Reservation tracking routes
Route::get('/reservations/track',
    [ReservationController::class, 'track'])
    ->name('reservations.track');

Route::post('/reservations/track',
    [ReservationController::class, 'lookup'])
    ->middleware('throttle:10,1')
    ->name('reservations.lookup');

// Reservation status route
Route::get('/reservations/status/{reference}',
    [ReservationController::class, 'show'])
    ->middleware('throttle:10,1')
    ->name('reservations.show');


// ========================================
// ADMINISTRATION ROUTES
// ========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // Administrator authentication.
    Route::get('/login', [
        AdminAuthController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        AdminAuthController::class,
        'store',
    ])->middleware('throttle:5,1')
      ->name('login.store');

    // Protected administration pages.
    Route::middleware(AdminMiddleware::class)
        ->group(function () {

            Route::post('/logout', [
                AdminAuthController::class,
                'destroy',
            ])->name('logout');

            Route::get('/', [
                AdminDashboardController::class,
                'index',
            ])->name('dashboard');

            // Accommodation CRUD.
            Route::resource(
                'accommodations',
                AdminAccommodationController::class
            )->except(['show']);

            // Reservation management.
            Route::get('/reservations', [
                AdminReservationController::class,
                'index',
            ])->name('reservations.index');

            Route::get('/reservations/{reservation}', [
                AdminReservationController::class,
                'show',
            ])->name('reservations.show');

            Route::patch('/reservations/{reservation}/status', [
                AdminReservationController::class,
                'updateStatus',
            ])->name('reservations.update-status');
        });
});
