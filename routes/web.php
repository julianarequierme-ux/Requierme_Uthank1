<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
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
