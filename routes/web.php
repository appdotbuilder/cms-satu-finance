<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeeTypeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Student management routes (Admin only)
    Route::middleware(App\Http\Middleware\EnsureUserIsAdministrator::class)->group(function () {
        Route::resource('students', StudentController::class);
        Route::resource('fee-types', FeeTypeController::class);
        Route::resource('invoices', InvoiceController::class);
    });
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
