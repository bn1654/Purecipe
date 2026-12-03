<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

// Uploaded images are stored outside the public directory (storage/app/uploads).
Route::get('uploads/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');

// Public discovery pages (thin controllers + Blade)
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('search', [RecipeController::class, 'search'])->name('search');

// Public user profile (editable only by its owner)
Route::livewire('user/{user}', 'pages::user.profile')->whereNumber('user')->name('user.profile');

Route::view('confirm-email', 'pages::auth.confirm-email')->name('confirm.email');

// Auth required pages
Route::middleware(['auth'])->group(function () {
    // NOTE: "create" MUST be declared before the "recipes/{recipe}" binding route.
    Route::livewire('recipes/create', 'pages::recipes.create')->name('recipes.create');

    Route::livewire('admin', 'pages::admin.dashboard')->name('admin.dashboard');
});

// Interactive recipe page (Livewire) — declared after "recipes/create".
Route::livewire('recipes/{recipe}', 'pages::recipes.detail')->name('recipes.detail');

// Authenticated dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
