<?php

use Illuminate\Support\Facades\Route;

// Public pages
Route::view('/', 'pages::home')->name('home');

Route::view('search', 'pages::search')->name('search');

Route::view('popular', 'pages::recipes.popular')->name('recipes.popular');

Route::view('seasonal', 'pages::recipes.seasonal')->name('recipes.seasonal');

Route::livewire('recipes/{id}', 'pages::recipes.detail')
    ->where('id', '[0-9]+')
    ->name('recipes.detail');

Route::view('confirm-email', 'pages::auth.confirm-email')->name('confirm.email');

// Auth required pages
Route::middleware(['auth'])->group(function () {
    Route::livewire('recipes/create', 'pages::recipes.create')->name('recipes.create');

    Route::livewire('user/{id}', 'pages::user.profile')
        ->where('id', '[0-9]+')
        ->name('user.profile');
});

// Admin pages
Route::middleware(['auth'])->group(function () {
    Route::livewire('admin', 'pages::admin.dashboard')->name('admin.dashboard');
});

// Authenticated dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
