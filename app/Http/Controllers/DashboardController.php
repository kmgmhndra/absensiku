<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\ShiftAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today();

        if ($user->isAdmin() || $user->isManager()) {
            return $this->adminDashboard($request, $user, $today);
        }

        return $this->employeeDashboard($request, $user, $today);
    }

    private function adminDashboard(Request $request, User $user, Carbon $today)
    {
        // Query base: admin sees all, manager sees their department
        $userQuery = User::active()->employees();
        if ($user->isManager()) {
            $userQuery->where('department_id', $user->department_id);
        }
        $totalEmployees = $userQuery->count();

        // Today's attendance stats
        $attendanceQuery = Attendance::forDate($today);
        if ($user->isManager()) {
            $attendanceQuery->whereHas('user', fn($q) => $q->where('department_id', $user->department_id));
        }

        $todayAttendances = $attendanceQuery->get();
        $totalHadir = $todayAttendances->count();
        $totalTerlambat = $todayAttendances->where('clock_in_status', 'late')->count()
            + $todayAttendances->where('clock_in_status', 'very_late')->count();
        $totalLembur = $todayAttendances->where('clock_out_status', 'overtime')->count();

        // Leave requests today
        $leaveQuery = LeaveRequest::approved()
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today);
        if ($user->isManager()) {
            $leaveQuery->whereHas('user', fn($q) => $q->where('department_id', $user->department_id));
        }
        $totalCuti = $leaveQuery->count();

        $totalAlfa = $totalEmployees - $totalHadir - $totalCuti;
        if ($totalAlfa < 0) $totalAlfa = 0;

        // Pending leave requests
        $pendingLeaves = LeaveRequest::pending()
            ->with('user')
            ->when($user->isManager(), fn($q) => $q->whereHas('user', fn($q2) => $q2->where('department_id', $user->department_id)))
            ->latest()
            ->take(5)
            ->get();

        // Employees who haven't clocked in
        $clockedInUserIds = $todayAttendances->pluck('user_id')->toArray();
        $notClockedIn = User::active()
            ->employees()
            ->when($user->isManager(), fn($q) => $q->where('department_id', $user->department_id))
            ->whereNotIn('id', $clockedInUserIds)
            ->with(['department', 'position'])
            ->take(10)
            ->get();

        // Weekly attendance chart data
        $weekStart = $today->copy()->startOfWeek();
        $weeklyData = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $dayAttendances = Attendance::forDate($date)
                ->when($user->isManager(), fn($q) => $q->whereHas('user', fn($q2) => $q2->where('department_id', $user->department_id)));

            $weeklyData[] = [
                'day' => $date->translatedFormat('D'),
                'date' => $date->format('d/m'),
                'hadir' => $dayAttendances->clone()->count(),
                'terlambat' => $dayAttendances->clone()->late()->count(),
            ];
        }

        // Recent attendances
        $recentAttendances = Attendance::with(['user', 'shiftAssignment.shift'])
            ->when($user->isManager(), fn($q) => $q->whereHas('user', fn($q2) => $q2->where('department_id', $user->department_id)))
            ->latest('clock_in')
            ->take(10)
            ->get();

        return view('dashboard.admin', compact(
            'totalEmployees', 'totalHadir', 'totalTerlambat', 'totalAlfa',
            'totalCuti', 'totalLembur', 'pendingLeaves', 'notClockedIn',
            'weeklyData', 'recentAttendances', 'user'
        ));
    }

    private function employeeDashboard(Request $request, User $user, Carbon $today)
    {
        // Today's shift
        $todayShift = $user->todayShift();
        $todayAttendance = $user->todayAttendance();

        // Weekly schedule
        $weeklySchedule = $user->weeklySchedule();

        // Recent attendance (last 7 days)
        $recentAttendances = $user->attendances()
            ->with('shiftAssignment.shift')
            ->orderByDesc('date')
            ->take(7)
            ->get();

        // Monthly stats
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();
        $monthlyAttendances = $user->attendances()
            ->betweenDates($monthStart, $monthEnd)
            ->get();

        $monthlyStats = [
            'hadir' => $monthlyAttendances->count(),
            'terlambat' => $monthlyAttendances->whereIn('clock_in_status', ['late', 'very_late'])->count(),
            'lembur_menit' => $monthlyAttendances->sum('overtime_minutes'),
            'total_jam' => $monthlyAttendances->sum('working_hours'),
        ];

        // Pending leave requests
        $pendingLeaves = $user->leaveRequests()
            ->pending()
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard.employee', compact(
            'todayShift', 'todayAttendance', 'weeklySchedule',
            'recentAttendances', 'monthlyStats', 'pendingLeaves', 'user'
        ));
    }
}
