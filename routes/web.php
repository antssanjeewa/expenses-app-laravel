<?php

use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route::get('dashboard', [ExpenseController::class, 'index'])->name('dashboard');
    Route::get('expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('expenses/pdf', [ExpenseController::class, 'pdf'])->name('expenses.pdf');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::post('expenses/import', [ExpenseController::class, 'import'])->name('expenses.import');
    

    Route::get('reports', [AnalysisController::class, 'report'])->name('reports');
    Route::get('reports/pdf', [AnalysisController::class, 'pdf'])->name('reports.pdf');
    Route::get('analysis', [AnalysisController::class, 'index'])->name('analysis');
});

require __DIR__.'/settings.php';
