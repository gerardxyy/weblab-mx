<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::post('/contact', [LandingController::class, 'contact'])->name('contact');
Route::get('/lang/{locale}', [LandingController::class, 'setLocale'])->name('lang.switch');
