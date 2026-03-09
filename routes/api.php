<?php

use App\Http\Controllers\Api\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All routes are prefixed with /api and protected by Sanctum auth.
| Authenticate with: Authorization: Bearer <your-token>
|
*/

Route::middleware('auth:sanctum')->group(function () {
    // Contacts CRUD
    Route::apiResource('contacts', ContactController::class);

    // Contact relationships
    Route::get('contacts/{id}/leads', [ContactController::class, 'leads']);

    // Current user info
    Route::get('user', function (\Illuminate\Http\Request $request) {
        return $request->user();
    });
});
