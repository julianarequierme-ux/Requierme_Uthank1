<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/debtor', [DebtorController::class, 'index'])->name('debtors.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtors.show');

Route::get('/debtors', [DebtorController::class, 'index'])->name('legacy.debtors.index');
Route::get('/debtors/{debtor}', [DebtorController::class, 'show'])->name('legacy.debtors.show');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

Route::resource('loans', LoanController::class)->only(['index', 'show']);
Route::get('reports/daily-collection', [ReportsController::class, 'dailyCollection'])
    ->name('reports.daily-collection');
Route::get('reports/daily_collection', [ReportsController::class, 'dailyCollection'])
    ->name('reports.daily_collection');
Route::get('reports/daily', [ReportsController::class, 'dailyCollection'])
    ->name('reports.daily');
Route::get('reports/overdue', [ReportsController::class, 'overdue'])
    ->name('reports.overdue');
