<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SendMailController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;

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

// Job routes - accessible by all authenticated users (READ ONLY)
Route::middleware(['auth'])->group(function () {
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    
    // Application routes - for users to apply
    Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
});

// Admin only routes (must be BEFORE general {id} routes)
Route::middleware(['auth', 'admin'])->group(function () {
    // Job management
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::post('/jobs/import', [JobController::class, 'import'])->name('jobs.import');
    Route::get('/jobs/template', [JobController::class, 'downloadTemplate'])->name('jobs.template');
    Route::get('/jobs/{id}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::get('/jobs/{id}/applicants', [ApplicationController::class, 'applicants'])->name('jobs.applicants');
    Route::put('/jobs/{id}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');
    
    // Application management
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::put('/applications/{id}', [ApplicationController::class, 'update'])->name('applications.update');
    Route::get('/applications/export', [ApplicationController::class, 'export'])->name('applications.export');
});

// Job detail - accessible by all authenticated users (must be AFTER specific routes)
Route::middleware(['auth'])->group(function () {
    Route::get('/jobs/{id}', [JobController::class, 'show'])->name('jobs.show');
});

require __DIR__.'/auth.php';
