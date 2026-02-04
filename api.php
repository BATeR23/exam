<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::post('/tasks', [TaskController::class, 'store']);
Route::get('/tasks', [TaskController::class, 'index']);
Route::patch('/tasks/{id}', [TaskController::class, 'update']);  
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);
php artisan install:api
php artisan install:api