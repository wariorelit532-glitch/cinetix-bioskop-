<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

// REST API Bioskop
Route::get('/movies', [ApiController::class, 'movies']);
Route::get('/showtimes', [ApiController::class, 'showtimes']);
Route::get('/seats', [ApiController::class, 'seats']);
Route::get('/bookings/{code}', [ApiController::class, 'getBooking']);
Route::post('/bookings', [ApiController::class, 'createBooking']);
