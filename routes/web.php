<?php

use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'login'])->name('login');
Route::post('/login', [DashboardController::class, 'authenticate'])->name('login.post');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');

    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Attendance (Employee self-service)
        Route::post('/attendance/checkin', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
        Route::post('/attendance/checkout', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
        Route::get('/attendance/my', [AttendanceController::class, 'myAttendance'])->name('attendance.my');

        // Leave Requests (All users)
        Route::get('/leaves', [LeaveRequestController::class, 'index'])->name('leaves.index');
        Route::post('/leaves', [LeaveRequestController::class, 'store'])->name('leaves.store');
        Route::delete('/leaves/{leave}/cancel', [LeaveRequestController::class, 'cancel'])->name('leaves.cancel');

        // Profile (Self-service)
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.me');
        Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('/profile/{user}/password', [ProfileController::class, 'update'])->name('profile.update-password');

        // Management Area (HR, Admin, Company Admin only)
        Route::middleware('manager')->group(function () {

            // Vacancies
            Route::resource('vacancies', VacancyController::class);

            // Employees
            Route::resource('employees', EmployeeController::class);

            // Attendance Report
            Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');

            // Leave Approval
            Route::put('/leaves/{leave}/status', [LeaveRequestController::class, 'updateStatus'])
                ->name('leaves.update-status');

            // Absences (HR records)
            Route::resource('absences', AbsenceController::class);

            // Companies
            Route::resource('companies', CompanyController::class);
        });
    });
});
