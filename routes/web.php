<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\AnalysisController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [ExpenseController::class, 'index'])->name('dashboard');
    Route::get('expenses', [ExpenseController::class, 'history'])->name('expenses.index');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::post('expenses/import', [ExpenseController::class, 'import'])->name('expenses.import');
    
    Route::inertia('reports', 'Reports')->name('reports');
    Route::get('analysis', [AnalysisController::class, 'index'])->name('analysis');
});

require __DIR__.'/settings.php';
