<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShiftAssignmentController;
use App\Http\Controllers\ShiftController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ========================
// Authenticated Routes
// ========================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ========================
    // All Authenticated Users
    // ========================

    // Attendance
    Route::get('/attendance/today', [AttendanceController::class, 'today'])->name('attendance.today');
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clock-in');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clock-out');
    Route::get('/attendance/history', [AttendanceController::class, 'index'])->name('attendance.history');

    // My Schedule
    Route::get('/my-schedule', [ShiftAssignmentController::class, 'mySchedule'])->name('my-schedule');

    // Leave Requests (own)
    Route::get('/leave-requests', [LeaveRequestController::class, 'index'])->name('leave-requests.index');
    Route::get('/leave-requests/create', [LeaveRequestController::class, 'create'])->name('leave-requests.create');
    Route::post('/leave-requests', [LeaveRequestController::class, 'store'])->name('leave-requests.store');
    Route::get('/leave-requests/{leaveRequest}', [LeaveRequestController::class, 'show'])->name('leave-requests.show');

    // ========================
    // Manager & Admin Routes
    // ========================
    Route::middleware('role:admin,manager')->group(function () {
        // Department attendance
        Route::get('/attendance/department', [AttendanceController::class, 'department'])->name('attendance.department');

        // Shift Assignments / Scheduling (View only for manager)
        Route::get('/schedules', [ShiftAssignmentController::class, 'index'])->name('schedules.index');
    });

    // ========================
    // Admin Only Routes
    // ========================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Shift Assignments / Scheduling (Create/Update/Delete)
        Route::post('/schedules', [ShiftAssignmentController::class, 'store'])->name('schedules.store');
        Route::post('/schedules/bulk', [ShiftAssignmentController::class, 'bulkStore'])->name('schedules.bulk-store');
        Route::delete('/schedules/{shiftAssignment}', [ShiftAssignmentController::class, 'destroy'])->name('schedules.destroy');

        // Leave Request Management
        Route::get('/leave-management', [LeaveRequestController::class, 'manage'])->name('leave-requests.manage');
        Route::post('/leave-requests/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])->name('leave-requests.approve');
        Route::post('/leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject');

        // Employees
        Route::resource('employees', EmployeeController::class);

        // Departments
        Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
        Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
        Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

        // Positions
        Route::get('/positions', [PositionController::class, 'index'])->name('positions.index');
        Route::post('/positions', [PositionController::class, 'store'])->name('positions.store');
        Route::put('/positions/{position}', [PositionController::class, 'update'])->name('positions.update');
        Route::delete('/positions/{position}', [PositionController::class, 'destroy'])->name('positions.destroy');

        // Shifts
        Route::resource('shifts', ShiftController::class);

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    });

    // API-like routes
    Route::get('/api/positions/{department}', [PositionController::class, 'byDepartment'])->name('api.positions');
});

require __DIR__.'/auth.php';
