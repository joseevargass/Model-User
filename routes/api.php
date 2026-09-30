<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::post('/login', [UserController::class, 'login']);

Route::put('/users/username', [UserController::class, 'updateUsername']);
Route::patch('/users/username', [UserController::class, 'updateUsername']);

Route::put('/users/email', [UserController::class, 'updateEmail']);
Route::patch('/users/email', [UserController::class, 'updateEmail']);

Route::put('/users/password', [UserController::class, 'updatePassword']);
Route::patch('/users/password', [UserController::class, 'updatePassword']);

Route::delete('/users', [UserController::class, 'destroy']);
