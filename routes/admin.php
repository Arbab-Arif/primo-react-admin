<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\PropertyCategoryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Language import/export routes (must be before resource routes)
    Route::get('languages/export', [LanguageController::class, 'export'])->name('languages.export');
    Route::post('languages/import', [LanguageController::class, 'import'])->name('languages.import');
    
    Route::resource('languages', LanguageController::class);
    
    // Property Category import/export routes (must be before resource routes)
    Route::get('property-categories/export', [PropertyCategoryController::class, 'export'])->name('property-categories.export');
    Route::post('property-categories/import', [PropertyCategoryController::class, 'import'])->name('property-categories.import');
    
    Route::resource('property-categories', PropertyCategoryController::class);
});

// Test route without auth
Route::get('test', function () {
    return \Inertia\Inertia::render('Test');
})->name('test');