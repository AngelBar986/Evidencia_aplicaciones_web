<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\GuestController;
use App\Http\Controllers\Api\ReservationController;

// RUTAS DE EVENTOS
Route::apiResource('events', EventController::class);

// RUTAS DE INVITADOS
Route::apiResource('guests', GuestController::class);

// RUTAS DE RESERVACIONES
Route::apiResource('reservations', ReservationController::class);
