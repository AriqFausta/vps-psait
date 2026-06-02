<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TechnologyController;

// ==================== AUTH ROUTES ====================

// Public auth routes dengan rate limiting
Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5 attempts per minute

Route::post('/auth/request-password-reset', [AuthController::class, 'requestPasswordReset'])
    ->middleware('throttle:3,1'); // 3 attempts per minute

Route::post('/auth/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('throttle:5,1'); // 5 attempts per minute

// Protected auth routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh-token', [AuthController::class, 'refreshToken']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);
    Route::get('/auth/user', [AuthController::class, 'getUser']);
});

// ==================== CONTENT ROUTES ====================

Route::middleware('api')->group(function () {
    // HERO ROUTES
    Route::get('/home', [HeroController::class, 'getHero']);
    Route::put('/home/{id}', [HeroController::class, 'updateHero']);

    // ABOUT ROUTES
    Route::get('/about', [AboutController::class, 'getAbout']);
    Route::put('/about/{id}', [AboutController::class, 'updateAbout']);
    Route::get('/about/skills', [AboutController::class, 'getSkills']);
    Route::post('/about/skills', [AboutController::class, 'addSkill']);
    Route::put('/about/skills/{id}', [AboutController::class, 'updateSkill']);
    Route::delete('/about/skills/{id}', [AboutController::class, 'deleteSkill']);

    // SERVICES ROUTES
    Route::get('/services', [ServicesController::class, 'getServices']);
    Route::post('/services', [ServicesController::class, 'addService']);
    Route::put('/services/{id}', [ServicesController::class, 'updateService']);
    Route::delete('/services/{id}', [ServicesController::class, 'deleteService']);

    // TECHNOLOGY ROUTES
    Route::get('/technologies/health', [TechnologyController::class, 'healthCheck']);
    Route::get('/technologies', [TechnologyController::class, 'getAllTechnologies']);
    Route::get('/technologies/categories', [TechnologyController::class, 'getCategories']);
    Route::get('/technologies/category/{categoryId}', [TechnologyController::class, 'getTechnologiesByCategory']);
    Route::post('/technologies/categories', [TechnologyController::class, 'addCategory']);
    Route::put('/technologies/categories/{id}', [TechnologyController::class, 'updateCategory']);
    Route::delete('/technologies/categories/{id}', [TechnologyController::class, 'deleteCategory']);
    Route::post('/technologies', [TechnologyController::class, 'addTechnology']);
    Route::put('/technologies/{id}', [TechnologyController::class, 'updateTechnology']);
    Route::delete('/technologies/{id}', [TechnologyController::class, 'deleteTechnology']);

    // PORTFOLIO ROUTES
    Route::get('/portfolio', [PortofolioController::class, 'getPortofolio']);
    Route::get('/portfolio/{id}', [PortofolioController::class, 'getPortfolioById']);
    Route::post('/portfolio', [PortofolioController::class, 'addPortofolio']);
    Route::put('/portfolio/{id}', [PortofolioController::class, 'updatePortofolio']);
    Route::delete('/portfolio/{id}', [PortofolioController::class, 'deletePortofolio']);

    // CONTACT ROUTES
    Route::get('/contact', [ContactController::class, 'getMessages']);
    Route::get('/contact-info', [ContactController::class, 'getContactInfo']);
    Route::post('/contact', [ContactController::class, 'sendContact']);
    Route::put('/contact-info', [ContactController::class, 'updateContactInfo']);
    Route::put('/contact-info/{id}', [ContactController::class, 'updateContactInfo']);
    Route::delete('/contact/{id}', [ContactController::class, 'deleteMessage']);

    // SETTINGS ROUTES
    Route::get('/test', [SettingsController::class, 'test']);
    Route::get('/settings', [SettingsController::class, 'getSettings']);
    Route::put('/settings', [SettingsController::class, 'updateSettings']);
    Route::put('/settings/{id}', [SettingsController::class, 'updateSettings']);
});
