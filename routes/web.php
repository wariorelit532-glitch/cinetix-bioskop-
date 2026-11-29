<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminMovieController;

// 1. Halaman Publik & Pemesanan Tiket
Route::get('/', [MovieController::class, 'index'])->name('home');
Route::get('/film/{slug}', [MovieController::class, 'show'])->name('movies.show');

Route::get('/pesan-tiket/{movieId?}', [BookingController::class, 'create'])->name('booking.create');
Route::get('/seats-data', [BookingController::class, 'seats'])->name('booking.seats');
Route::post('/booking/checkout', [BookingController::class, 'store'])->name('booking.store');
Route::get('/cek-tiket', [BookingController::class, 'check'])->name('booking.check');

// 2. Autentikasi Pengguna & Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Panel Admin (Dilindungi Auth & AdminMiddleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminMovieController::class, 'index'])->name('dashboard');
    Route::get('/film/tambah', [AdminMovieController::class, 'create'])->name('movies.create');
    Route::post('/film', [AdminMovieController::class, 'store'])->name('movies.store');
    Route::delete('/film/{id}', [AdminMovieController::class, 'destroy'])->name('movies.destroy');
});
