<?php

use App\Http\Controllers\DailyCollectionReportController;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DebtorController::class, 'index'])->name('home');

Route::get('/debtor', [DebtorController::class, 'index'])->name('debtors.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtors.show');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

Route::get('/daily-collection-report', [DailyCollectionReportController::class, 'index'])
    ->name('daily-collection-report');
Route::get('/daily-collection', [DailyCollectionReportController::class, 'index'])
    ->name('daily-collection');
