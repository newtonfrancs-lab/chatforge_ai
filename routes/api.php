
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatbotController;

// Public authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', [AuthController::class, 'profile']);

    // Chatbot Management
    Route::post('/chatbots', [ChatbotController::class, 'store']);
    Route::get('/chatbots', [ChatbotController::class, 'index']);
    Route::get('/chatbots/{id}', [ChatbotController::class, 'show']);
    Route::put('/chatbots/{id}', [ChatbotController::class, 'update']);
    Route::delete('/chatbots/{id}', [ChatbotController::class, 'destroy']);

});
