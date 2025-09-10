<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserCreditController;

Route::post('/credits', [UserCreditController::class, 'store']);
Route::get('/credits', [UserCreditController::class, 'index']);

