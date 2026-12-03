<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

// NASCODE Project Management
use App\Http\Controllers\Admin\ProjectController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('projects', ProjectController::class)
        ->except(['show']);
});


// NASCODE Skills Management
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('skills', \App\Http\Controllers\Admin\SkillController::class)->except(['show']);
});

// NASCODE Category Management
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)
        ->except(['show']);
});
// NASCODE Services Management
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class)
        ->except(['show']);
});
// NASCODE Messages Center
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('messages', [\App\Http\Controllers\Admin\MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'show'])->name('messages.show');
    Route::patch('messages/{message}/toggle-read', [\App\Http\Controllers\Admin\MessageController::class, 'toggleRead'])->name('messages.toggle-read');
    Route::delete('messages/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'destroy'])->name('messages.destroy');
});
// NASCODE Social Links Management
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('social-links', [\App\Http\Controllers\Admin\SocialLinkController::class, 'index'])->name('social-links.index');
    Route::get('social-links/create', [\App\Http\Controllers\Admin\SocialLinkController::class, 'create'])->name('social-links.create');
    Route::post('social-links', [\App\Http\Controllers\Admin\SocialLinkController::class, 'store'])->name('social-links.store');
    Route::get('social-links/{socialLink}/edit', [\App\Http\Controllers\Admin\SocialLinkController::class, 'edit'])->name('social-links.edit');
    Route::put('social-links/{socialLink}', [\App\Http\Controllers\Admin\SocialLinkController::class, 'update'])->name('social-links.update');
    Route::patch('social-links/{socialLink}/toggle-status', [\App\Http\Controllers\Admin\SocialLinkController::class, 'toggleStatus'])->name('social-links.toggle-status');
    Route::delete('social-links/{socialLink}', [\App\Http\Controllers\Admin\SocialLinkController::class, 'destroy'])->name('social-links.destroy');
});
// NASCODE Site Settings
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('settings', [\App\Http\Controllers\Admin\SiteSettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [\App\Http\Controllers\Admin\SiteSettingController::class, 'update'])->name('settings.update');
});