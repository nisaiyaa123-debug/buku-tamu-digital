<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;

Route::get('/tamu', [TamuController::class, 'index']);
Route::post('/tamu', [TamuController::class, 'store']);