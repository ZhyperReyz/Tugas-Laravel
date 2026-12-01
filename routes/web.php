<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect()->route('events.index');
});

Route::resource('events', EventController::class)->only(['index', 'show']);

Route::get('/events/{event}/booking', [BookingController::class, 'create'])
    ->name('bookings.create');

Route::post('/events/{event}/booking', [BookingController::class, 'store'])
    ->name('bookings.store');

Route::get('/booking/{id}', [BookingController::class, 'show'])
    ->name('bookings.show');

Route::get('/bookings', [BookingController::class, 'indexAdmin'])
    ->name('bookings.index');

Route::resource('/products', ProductController::class);
