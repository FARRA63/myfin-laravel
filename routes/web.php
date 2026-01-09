<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;

Route::get('/report/pdf', [ReportController::class, 'exportPdf'])
    ->middleware(['auth'])
    ->name('report.pdf');

Route::middleware(['auth'])->group(function () {

    // Income CRUD
    Route::resource('incomes', IncomeController::class);

    // Expense CRUD
    Route::resource('expenses', ExpenseController::class);

});


Route::middleware(['auth'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
});

Route::get('/', function () {
    return view('welcome');
});

// dashboard + auto filter
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('incomes', IncomeController::class);
});



require __DIR__.'/auth.php';
