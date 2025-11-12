<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SendMailController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/send-email', [SendMailController::class, 'index'])->name('kirim-email');
Route::post('/post-email', [SendMailController::class, 'store'])->name('post-email');
