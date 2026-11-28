<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SosApiController;
use App\Http\Controllers\Api\FamilyApiController;
use App\Http\Controllers\Frontend\ProfileController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/fcm-token', [ProfileController::class, 'updateFcmToken']);
    Route::post('/sos/trigger', [SosApiController::class, 'trigger']);
    Route::post('/sos/{id}/location', [SosApiController::class, 'updateLocation']);
    Route::post('/sos/{id}/resolve', [SosApiController::class, 'resolve']);

    Route::get('/family/members', [FamilyApiController::class, 'members']);
    Route::post('/family/invite', [FamilyApiController::class, 'invite']);
    Route::post('/family/accept', [FamilyApiController::class, 'accept']);
    Route::delete('/family/members/{id}', [FamilyApiController::class, 'remove']);
});
