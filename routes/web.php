<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Trip routes
    Route::resource('trips', \App\Http\Controllers\TripController::class);

    // Expense routes (nested under trips)
    Route::post('/trips/{trip}/expenses', [\App\Http\Controllers\ExpenseController::class, 'store'])->name('trips.expenses.store');
    Route::patch('/trips/{trip}/expenses/{expense}', [\App\Http\Controllers\ExpenseController::class, 'update'])->name('trips.expenses.update');
    Route::delete('/trips/{trip}/expenses/{expense}', [\App\Http\Controllers\ExpenseController::class, 'destroy'])->name('trips.expenses.destroy');
});

require __DIR__.'/auth.php';
