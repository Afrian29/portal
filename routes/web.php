<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

// Public Portal Routes
Route::get('/', [PortalController::class , 'index'])->name('beranda');
Route::get('/layanan/{slug}', [PortalController::class , 'layanan'])->name('layanan.detail');
Route::get('/papan-suara', [PortalController::class, 'papanSuara'])->name('papan_suara.index');
Route::post('/lapor-kendala', [PortalController::class , 'storeIncident'])->name('incidents.store');
Route::post('/saran', [PortalController::class , 'storeSuggestion'])->name('suggestions.store');
Route::post('/saran/{id}/komentar', [PortalController::class, 'storeComment'])->name('suggestions.comments.store');

// Admin Auth Routes
Route::get('/admin/login', [AuthController::class , 'showLogin'])->name('login')->middleware('guest');
Route::post('/admin/login', [AuthController::class , 'login'])->name('login.post')->middleware('guest');
Route::post('/admin/logout', [AuthController::class , 'logout'])->name('logout');

// Protected Admin Panel Routes
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class , 'index'])->name('admin.dashboard');
    Route::post('/settings', [AdminController::class , 'updateSettings'])->name('admin.settings.update');

    // Portal Services
    Route::get('/services', [AdminController::class , 'services'])->name('admin.services.index');
    Route::post('/services', [AdminController::class , 'storeService'])->name('admin.services.store');
    Route::put('/services/{id}', [AdminController::class , 'updateService'])->name('admin.services.update');
    Route::delete('/services/{id}', [AdminController::class , 'destroyService'])->name('admin.services.destroy');

    // Incidents (Ticketing)
    Route::get('/incidents', [AdminController::class , 'incidents'])->name('admin.incidents.index');
    Route::patch('/incidents/{id}/resolve', [AdminController::class , 'resolveIncident'])->name('admin.incidents.resolve');

    // Suggestions (CSI Forum)
    Route::get('/suggestions', [AdminController::class , 'suggestions'])->name('admin.suggestions.index');
    Route::patch('/suggestions/{id}/approve', [AdminController::class , 'approveSuggestion'])->name('admin.suggestions.approve');
    Route::patch('/suggestions/{id}/feature', [AdminController::class , 'toggleFeatureSuggestion'])->name('admin.suggestions.feature');
    Route::delete('/suggestions/{id}', [AdminController::class , 'destroySuggestion'])->name('admin.suggestions.destroy');
});
