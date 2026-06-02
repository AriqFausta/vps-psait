<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

// Frontend Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{id}', [PageController::class, 'portfolioDetail'])->name('portfolio.detail');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/technologies', [PageController::class, 'technologies'])->name('technologies');
Route::post('/contact', [PageController::class, 'contactStore'])->name('contact.store');

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'loginPage'])->name('admin.login');
    Route::post('/authenticate', [AdminController::class, 'authenticate'])->name('admin.authenticate');

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/hero', [AdminController::class, 'hero'])->name('admin.hero');
        Route::get('/about', [AdminController::class, 'about'])->name('admin.about');
        Route::get('/services', [AdminController::class, 'services'])->name('admin.services');
        Route::get('/technologies', [AdminController::class, 'technologies'])->name('admin.technologies');
        Route::get('/portfolio', [AdminController::class, 'portfolio'])->name('admin.portfolio');
        Route::get('/contact', [AdminController::class, 'contact'])->name('admin.contact');
        Route::get('/messages', [AdminController::class, 'messages'])->name('admin.messages');
        Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
        
        // Profile Routes
        Route::get('/profile', [ProfileController::class, 'show'])->name('admin.profile');
        Route::get('/edit-password', [ProfileController::class, 'editPassword'])->name('admin.edit-password');
        Route::post('/update-password', [ProfileController::class, 'updatePassword'])->name('admin.update-password');
    });
});

