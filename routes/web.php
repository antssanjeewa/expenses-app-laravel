<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

use App\Http\Controllers\ExpenseController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [ExpenseController::class, 'index'])->name('dashboard');
    Route::get('expenses', [ExpenseController::class, 'history'])->name('expenses.index');
    
    Route::inertia('reports', 'Reports')->name('reports');
    Route::inertia('analysis', 'Analysis')->name('analysis');
});

require __DIR__.'/settings.php';
