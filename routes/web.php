<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\MuralInspectionController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});
Route::middleware('auth')->group(function () {
    Route::resource('inspections', MuralInspectionController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('/reports/export/xlsx', [ReportController::class, 'xlsx'])->name('reports.xlsx');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
