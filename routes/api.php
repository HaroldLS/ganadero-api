<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FincaController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\PesajeController;
use App\Http\Controllers\VacunaController;
use App\Http\Controllers\VacunacionController;
use App\Http\Controllers\EnfermedadController;
use App\Http\Controllers\MontaController;
use App\Http\Controllers\PartoController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('fincas', FincaController::class);
    Route::apiResource('animales', AnimalController::class);
    Route::apiResource('pesajes', PesajeController::class);
    Route::apiResource('vacunas', VacunaController::class);
    Route::apiResource('vacunaciones', VacunacionController::class);
    Route::apiResource('enfermedades', EnfermedadController::class);
    Route::apiResource('montas', MontaController::class);
    Route::apiResource('partos', PartoController::class);
});