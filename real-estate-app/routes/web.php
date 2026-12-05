<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

// Public welcome page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes only for guests (not logged in)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.perform');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
});

// Protected routes only for logged-in users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Separate page showing only the logged-in user's listings
    Route::get('/my-listings', [PropertyController::class, 'myListings'])->name('properties.my');

    // Standard Laravel CRUD resource routes for properties (index, create, store, show, edit, update, destroy)
    Route::resource('properties', PropertyController::class);

    // Fallback route to display property images even if storage symlink is missing
    Route::get('/properties/{property}/image', [PropertyController::class, 'image'])->name('properties.image');
});
