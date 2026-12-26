<?php

use Illuminate\Support\Facades\Route;


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get(
    '/categories',
    [
        App\Http\Controllers\CategoryController::class,
        'index'
    ]
);

// Page Routes
Route::get('/', [App\Http\Controllers\PageController::class, 'index'])->name('pages.home');
Route::get('/booking', [App\Http\Controllers\PageController::class, 'booking'])->name('pages.booking');
Route::get('/services', [App\Http\Controllers\PageController::class, 'services'])->name('pages.services');
Route::get('/rooms', [App\Http\Controllers\PageController::class, 'rooms'])->name('pages.rooms');
Route::get('/contact', [App\Http\Controllers\PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [App\Http\Controllers\PageController::class, 'sendContactMessage'])->name('pages.contact.send');

// Backend Routes
Route::group([
    'middleware' => ['auth', 'role:admin']
], function () {
    Route::resource('/backend/services', App\Http\Controllers\Backend\ServiceController::class);
});

// Customer: booking
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/bookings', [App\Http\Controllers\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create/{roomType}', [App\Http\Controllers\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/{roomType}', [App\Http\Controllers\BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}/cancel', [App\Http\Controllers\BookingController::class, 'cancel'])->name('bookings.cancel');
});

// Property owner: approve / decline
Route::middleware(['auth', 'role:property_owner'])->group(function () {
    Route::get('/owner/bookings', [App\Http\Controllers\OwnerBookingController::class, 'index'])->name('owner.bookings.index');
    Route::patch('/owner/bookings/{booking}', [App\Http\Controllers\OwnerBookingController::class, 'update'])->name('owner.bookings.update');
});

// Admin: all bookings, assign owners to room types
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/bookings', [App\Http\Controllers\AdminController::class, 'bookings'])->name('admin.bookings');
    Route::patch('/admin/room-types/{roomType}/owner', [App\Http\Controllers\AdminController::class, 'assignOwner'])->name('admin.room-types.owner');
});
