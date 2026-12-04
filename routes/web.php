<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('uploads/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('search', [RecipeController::class, 'search'])->name('search');

Route::livewire('user/{user}', 'pages::user.profile')->whereNumber('user')->name('user.profile');

Route::view('confirm-email', 'pages::auth.confirm-email')->name('confirm.email');

Route::middleware(['auth'])->group(function () {

    Route::livewire('recipes/create', 'pages::recipes.create')->name('recipes.create');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::livewire('admin', 'pages::admin.dashboard')->name('admin.dashboard');
});

Route::livewire('recipes/{recipe}', 'pages::recipes.detail')->name('recipes.detail');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
