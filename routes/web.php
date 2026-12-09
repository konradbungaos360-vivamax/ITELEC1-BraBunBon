<?php

use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AccommodationController;
use App\Http\Controllers\ContactController;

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