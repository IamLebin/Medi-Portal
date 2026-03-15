<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\PatientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/chat', [ChatController::class, 'conversation']);
<<<<<<< Updated upstream
=======
Route::post('/generate-soap', [ChatController::class, 'generateSoap']);
Route::post('/transcribe-audio', [ChatController::class, 'transcribeAudio']);
Route::post('/clinical-support', [ChatController::class, 'analyzeSymptoms']);
>>>>>>> Stashed changes

// React App API Routes
Route::apiResource('consultations', ConsultationController::class);
Route::apiResource('patients', PatientController::class);
