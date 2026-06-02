<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsAppController;

// Root route - return API status JSON instead of view
Route::get('/', function () {
    return response()->json([
        'message' => 'API Server is running',
        'version' => '1.0.0',
        'status' => 'active'
    ]);
});

// WhatsApp API routes
Route::prefix('api')->group(function () {
    Route::get('/whatsapp', [WhatsAppController::class, 'getWhatsAppNumber']);
    Route::get('/contact-info', [WhatsAppController::class, 'getContactInfo']);
});
