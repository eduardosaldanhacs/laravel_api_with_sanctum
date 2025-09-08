<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;

Route::get('/status', function() {
    return response()->json(
        [
            'status' => 'ok',
            'message' => "Api is running"
        ],
        200   
    );
});

Route::apiResource('clients', ClientController::class);

Route::post('/login', [AuthController::class, 'login']);