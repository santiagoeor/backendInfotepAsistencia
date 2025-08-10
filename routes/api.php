<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\users\usersController;
use App\Http\Controllers\asistencias\asistenciasController;


Route::post('v1/login', [authController::class, 'login']);
Route::get('v1/pruebas', [authController::class, 'pruebas']);

Route::post('v1/users', [usersController::class, 'create']);
Route::get('v1/users/validateUser', [usersController::class, 'validateUniqueUser']);

Route::get('v1/getQrToken', [asistenciasController::class, 'getQrToken']);
Route::get('v1/escanear', [asistenciasController::class, 'escanear']);

Route::group(['middleware' => ['jwt.verify']], function () {

    Route::post('v1/logout', [authController::class, 'logout']);

    Route::prefix('v1')->group(function () {
        require __DIR__ . '/users/api_users.php';
    });
});