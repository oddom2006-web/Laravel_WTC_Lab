<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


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
Route::get('/home', [App\Http\Controllers\PageController::class, 'index'])->name('pages.home');
Route::get('/', [App\Http\Controllers\PageController::class, 'index'])->name('pages.home');
Route::get('/services', [App\Http\Controllers\PageController::class, 'services'])->name('pages.services');
Route::get('/rooms', [App\Http\Controllers\PageController::class, 'rooms'])->name('pages.rooms');
Route::get('/contact', [App\Http\Controllers\PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [App\Http\Controllers\PageController::class, 'sendContactMessage'])->name('pages.contact.send');

// Role-based Routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        });
    });

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('owner.dashboard');
        });
    });

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('customer.dashboard');
        });
    });

// Backend Routes
Route::group([
    'middleware' => 'auth'
], function () {
    Route::resource('/backend/services', App\Http\Controllers\Backend\ServiceController::class);
});
