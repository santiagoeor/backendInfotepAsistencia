<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\users\usersController;

Route::get('users', [usersController::class, 'index']);
Route::get('users/search', [usersController::class, 'search']);
Route::get('users/validateUpdateUser', [usersController::class, 'validateUniqueUpdateUser']);
Route::get('users/{id}', [usersController::class, 'show']);
Route::put('users/update_pass/{id}', [usersController::class, 'update_password']);
Route::put('users/{id}', [usersController::class, 'update']);
Route::delete('users/{id}', [usersController::class, 'destroy']);