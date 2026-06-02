<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\Api\WhatsAppController;

Route::middleware('api')->group(function () {
    // WhatsApp
    Route::get('/whatsapp', [WhatsAppController::class, 'getWhatsAppNumber']);
    Route::get('/contact-info', [WhatsAppController::class, 'getContactInfo']);

    // Hero
    Route::get('/hero', [AdminApiController::class, 'getHero']);
    Route::put('/hero', [AdminApiController::class, 'updateHero']);

    // About
    Route::get('/about', [AdminApiController::class, 'getAbout']);
    Route::put('/about', [AdminApiController::class, 'updateAbout']);
    Route::get('/about/skills', [AdminApiController::class, 'getSkills']);
    Route::post('/about/skills', [AdminApiController::class, 'createSkill']);
    Route::put('/about/skills/{id}', [AdminApiController::class, 'updateSkill']);
    Route::delete('/about/skills/{id}', [AdminApiController::class, 'deleteSkill']);

    // Services
    Route::get('/services', [AdminApiController::class, 'getServices']);
    Route::post('/services', [AdminApiController::class, 'createService']);
    Route::put('/services/{id}', [AdminApiController::class, 'updateService']);
    Route::delete('/services/{id}', [AdminApiController::class, 'deleteService']);

    // Portfolio
    Route::get('/portfolio', [AdminApiController::class, 'getPortfolio']);
    Route::post('/portfolio', [AdminApiController::class, 'createPortfolio']);
    Route::put('/portfolio/{id}', [AdminApiController::class, 'updatePortfolio']);
    Route::delete('/portfolio/{id}', [AdminApiController::class, 'deletePortfolio']);

    // Contact Info
    Route::get('/contact-info', [AdminApiController::class, 'getContactInfo']);
    Route::put('/contact-info', [AdminApiController::class, 'updateContactInfo']);

    // Messages
    Route::get('/contact', [AdminApiController::class, 'getMessages']);
    Route::delete('/contact/{id}', [AdminApiController::class, 'deleteMessage']);

    // Settings
    Route::get('/settings', [AdminApiController::class, 'getSettings']);
    Route::put('/settings', [AdminApiController::class, 'updateSettings']);
    Route::put('/change-password', [AdminApiController::class, 'changePassword']);
});
