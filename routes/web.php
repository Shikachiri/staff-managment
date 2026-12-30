<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('staff', StaffController::class);
Route::resource('departments', DepartmentController::class)->except(['show']);

Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
Route::patch('/attendance/{staff}/status', [AttendanceController::class, 'updateStatus'])->name('attendance.update-status');

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

Route::post('/logout', function () {
    return redirect()
        ->route('dashboard')
        ->with('success', 'Demo mode: You are already signed in as Admin User.');
})->name('logout');
