<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Public Routes (Landing Page)
|--------------------------------------------------------------------------
*/

Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/cars', 'cars')->name('cars');
    Route::get('/cars/{id}', 'carDetail')->name('car.detail');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'sendContact')->name('contact.send');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected)
|--------------------------------------------------------------------------
|
| Untuk mengamankan dashboard admin, pastikan middleware 'auth' dan 'admin'
| sudah dideklarasikan di bootstrap/app.php:
|
|   $middleware->alias([
|       'admin' => \App\Http\Middleware\AdminMiddleware::class,
|   ]);
|
| Setelah itu, jalankan php artisan make:middleware AdminMiddleware
| dan isi logika pengecekan role di sana.
|
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard utama
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        // CRUD kendaraan
        Route::resource('vehicles', VehicleController::class);

        // Data kontak (read-only + delete)
        Route::resource('contacts', ContactController::class)
            ->only(['index', 'show', 'destroy']);
    });

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
|
| Ini memuat route login/register/logout dari Breeze atau Fortify.
|
*/
require __DIR__ . '/auth.php';
