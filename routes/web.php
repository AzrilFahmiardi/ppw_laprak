<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SendMailController;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Email routes
Route::get('/send-email', [SendMailController::class, 'index'])->name('kirim-email');
Route::post('/post-email', [SendMailController::class, 'store'])->name('post-email');

require __DIR__.'/auth.php';
