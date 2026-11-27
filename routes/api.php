<?php

use App\Http\Controllers\Api\ConcertController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

Route::get('/concerts', [ConcertController::class, 'index']);
Route::get('/concerts/{id}', [ConcertController::class, 'show']);
Route::post('/concerts', [ConcertController::class, 'store']);
Route::put('/concerts/{id}', [ConcertController::class, 'update']);
Route::delete('/concerts/{id}', [ConcertController::class, 'destroy']);

Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
Route::put('/orders/{id}/verify', [OrderController::class, 'verify']);

Route::get('/stats', [StatsController::class, 'index']);
