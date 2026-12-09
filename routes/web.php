<?php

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
    