<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;

Route::prefix('v1')->group(function () {

    Route::get('/health', function () {

        return response()->json([
            'success' => true,
            'message' => 'API funcionando correctamente'
        ]);

    });

    /*
    |--------------------------------------------------------------------------
    | AUTH
    |--------------------------------------------------------------------------
    */

    Route::post('/login', [
        AuthController::class,
        'login'
    ]);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [
            AuthController::class,
            'logout'
        ]);

        Route::get('/me', function () {

            return response()->json([
                'success' => true,
                'data' => auth()->user()
            ]);

        });

    });

});
