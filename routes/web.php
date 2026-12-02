<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransmittedReportController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    Route::patch('/claims/{claim}/advance-stage', [ClaimController::class, 'advanceStage'])->name('claims.advance-stage');

    Route::get('/claims/import', [ClaimController::class, 'showImportForm'])->name('claims.import.form');

    Route::post('/claims/import', [ClaimController::class, 'import'])->name('claims.import.store');

    Route::resource('claims', ClaimController::class);

    Route::get('/reports/transmitted', [TransmittedReportController::class, 'index'])
    ->name('reports.transmitted');
});

Route::get('/audit-logs', function () {
        $logs = \App\Models\ClaimAuditLog::with(['claim', 'user'])
            ->latest()
            ->paginate(25);

        return view('audit-logs.index', compact('logs'));
})->name('audit-logs.index');
