<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccessLogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\IsAdmin;

// Root redirects to dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

// Admin user management
Route::middleware(['auth', IsAdmin::class])->prefix('admin')->name('admin.')->group(function() {
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create'); // added
    Route::post('users', [UserController::class, 'store'])->name('users.store'); // added
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// Protected routes
Route::middleware(['auth'])->group(function () {

    // Dashboard redirects to monthly attendance
    Route::get('/dashboard', fn() => redirect()->route('access_logs.monthly'))->name('dashboard');

    // Access logs CRUD
    Route::get('/access-logs', [AccessLogController::class, 'index'])->name('access_logs.index');
    Route::get('/access-logs/create', [AccessLogController::class, 'create'])->name('access_logs.create');
    Route::post('/access-logs', [AccessLogController::class, 'store'])->name('access_logs.store');

    // Attendance Reports
    Route::prefix('reports')->group(function () {
        Route::get('/daily', [AccessLogController::class, 'daily'])->name('access_logs.daily');
        Route::get('/monthly', [AccessLogController::class, 'monthly'])->name('access_logs.monthly');
        Route::get('/today', [AccessLogController::class, 'todaysAttendance'])->name('access_logs.todays_attendance');
        Route::get('/device', [AccessLogController::class, 'deviceReport'])->name('access_logs.device_report');

        // Export routes
        Route::get('/monthly/csv', [AccessLogController::class, 'exportCsv'])->name('attendance.export.monthly.csv');
        Route::get('/monthly/pdf', [AccessLogController::class, 'monthlyPdf'])->name('attendance.export.monthly.pdf');
        Route::get('/daily/csv', [AccessLogController::class, 'exportDailyCsv'])->name('attendance.export.daily.csv');
        Route::get('/daily/pdf', [AccessLogController::class, 'exportDailyPdf'])->name('attendance.export.daily.pdf');
    });
});

// Auth routes
require __DIR__.'/auth.php';