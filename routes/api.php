<?php

use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\ClassApiController;
use App\Http\Controllers\Api\MemberApiController;
use Illuminate\Support\Facades\Route;

Route::get('/classes', [ClassApiController::class, 'index']);

Route::get('/classes/{id}', [ClassApiController::class, 'show']);

Route::post('/bookings', [BookingApiController::class, 'store'])->middleware([
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Session\Middleware\StartSession::class,
    'auth',
]);

Route::get('/members/{id}/subscription', [MemberApiController::class, 'subscription']);
