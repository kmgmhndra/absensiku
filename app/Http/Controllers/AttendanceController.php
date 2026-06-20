<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CompanySetting;
use App\Models\ShiftAssignment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Show attendance history
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = $user->attendances()->with('shiftAssignment.shift');

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('clock_in_status', $request->status);
        }

        $attendances = $query->orderByDesc('date')->paginate(15);

        return view('attendance.index', compact('attendances'));
    }

    /**
     * Show today's clock page
     */
    public function today(Request $request)
    {
        $user = $request->user();
        $todayShift = $user->todayShift();
        $todayAttendance = $user->todayAttendance();

        $officeLat = CompanySetting::getOfficeLatitude();
        $officeLng = CompanySetting::getOfficeLongitude();
        $allowedRadius = CompanySetting::getAllowedRadius();
        $officeAddress = CompanySetting::getValue('office_address', '');

        return view('attendance.today', compact(
            'todayShift', 'todayAttendance', 'officeLat', 'officeLng',
            'allowedRadius', 'officeAddress'
        ));
    }

    /**
     * Clock In
     */
    public function clockIn(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = $request->user();
        $today = Carbon::today();
        $now = Carbon::now();

        // Check if already clocked in today
        if ($user->hasClockedInToday()) {
            return back()->with('error', 'Anda sudah melakukan clock-in hari ini.');
        }

        // Get today's shift assignment
        $shiftAssignment = $user->todayShift();
        if (!$shiftAssignment) {
            return back()->with('error', 'Anda tidak memiliki jadwal shift untuk hari ini.');
        }

        // Validate geolocation
        $officeLat = CompanySetting::getOfficeLatitude();
        $officeLng = CompanySetting::getOfficeLongitude();
        $allowedRadius = CompanySetting::getAllowedRadius();

        $distance = Attendance::calculateDistance(
            $request->latitude, $request->longitude,
            $officeLat, $officeLng
        );

        if ($distance > $allowedRadius) {
            return back()->with('error', 'Anda berada di luar radius kantor (' . round($distance) . 'm dari kantor). Radius yang diizinkan: ' . $allowedRadius . 'm.');
        }

        // Calculate lateness
        $shiftStart = Carbon::createFromTimeString($shiftAssignment->shift->start_time);
        $gracePeriod = $shiftAssignment->shift->grace_period_minutes;

        $lateMinutes = 0;
        $clockInStatus = 'on_time';

        if ($now->gt($shiftStart->copy()->addMinutes($gracePeriod))) {
            $lateMinutes = $now->diffInMinutes($shiftStart);
            $clockInStatus = $lateMinutes > 60 ? 'very_late' : 'late';
        }

        // Create attendance record
        Attendance::create([
            'user_id' => $user->id,
            'shift_assignment_id' => $shiftAssignment->id,
            'date' => $today,
            'clock_in' => $now,
            'clock_in_status' => $clockInStatus,
            'late_minutes' => $lateMinutes,
            'clock_in_notes' => $request->notes,
            'clock_in_ip' => $request->ip(),
            'clock_in_latitude' => $request->latitude,
            'clock_in_longitude' => $request->longitude,
            'clock_in_distance' => round($distance, 2),
            'clock_in_device' => $request->userAgent(),
        ]);

        $message = 'Clock-in berhasil pada ' . $now->format('H:i:s');
        if ($clockInStatus !== 'on_time') {
            $message .= ' (Terlambat ' . $lateMinutes . ' menit)';
        }

        return back()->with('success', $message);
    }

    /**
     * Clock Out
     */
    public function clockOut(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = $request->user();
        $now = Carbon::now();

        // Find today's attendance
        $attendance = $user->todayAttendance();

        if (!$attendance) {
            return back()->with('error', 'Anda belum melakukan clock-in hari ini.');
        }

        if ($attendance->has_clocked_out) {
            return back()->with('error', 'Anda sudah melakukan clock-out hari ini.');
        }

        // Validate geolocation
        $officeLat = CompanySetting::getOfficeLatitude();
        $officeLng = CompanySetting::getOfficeLongitude();
        $allowedRadius = CompanySetting::getAllowedRadius();

        $distance = Attendance::calculateDistance(
            $request->latitude, $request->longitude,
            $officeLat, $officeLng
        );

        if ($distance > $allowedRadius) {
            return back()->with('error', 'Anda berada di luar radius kantor (' . round($distance) . 'm dari kantor). Radius yang diizinkan: ' . $allowedRadius . 'm.');
        }

        // Get shift info
        $shiftAssignment = $attendance->shiftAssignment;
        $shift = $shiftAssignment?->shift;

        $clockOutStatus = 'on_time';
        $earlyLeaveMinutes = 0;
        $overtimeMinutes = 0;

        if ($shift) {
            $shiftEnd = Carbon::createFromTimeString($shift->end_time);
            if ($shift->is_overnight) {
                $shiftEnd->addDay();
            }

            if ($now->lt($shiftEnd)) {
                $earlyLeaveMinutes = $now->diffInMinutes($shiftEnd);
                $clockOutStatus = 'early_leave';
            } elseif ($now->gt($shiftEnd->copy()->addMinutes(15))) {
                $overtimeMinutes = $now->diffInMinutes($shiftEnd);
                $clockOutStatus = 'overtime';
            }
        }

        // Calculate working hours
        $workingHours = $attendance->clock_in->diffInMinutes($now) / 60;

        $attendance->update([
            'clock_out' => $now,
            'clock_out_status' => $clockOutStatus,
            'early_leave_minutes' => $earlyLeaveMinutes,
            'overtime_minutes' => $overtimeMinutes,
            'working_hours' => round($workingHours, 2),
            'clock_out_notes' => $request->notes,
            'clock_out_ip' => $request->ip(),
            'clock_out_latitude' => $request->latitude,
            'clock_out_longitude' => $request->longitude,
            'clock_out_distance' => round($distance, 2),
            'clock_out_device' => $request->userAgent(),
        ]);

        // Update shift assignment status
        if ($shiftAssignment) {
            $shiftAssignment->update(['status' => 'completed']);
        }

        $message = 'Clock-out berhasil pada ' . $now->format('H:i:s');
        if ($clockOutStatus === 'overtime') {
            $message .= ' (Lembur ' . $overtimeMinutes . ' menit)';
        } elseif ($clockOutStatus === 'early_leave') {
            $message .= ' (Pulang awal ' . $earlyLeaveMinutes . ' menit)';
        }

        return back()->with('success', $message);
    }

    /**
     * Department attendance overview (manager/admin)
     */
    public function department(Request $request)
    {
        $user = $request->user();
        $date = $request->filled('date') ? Carbon::parse($request->date) : Carbon::today();

        $query = Attendance::with(['user.department', 'user.position', 'shiftAssignment.shift'])
            ->forDate($date);

        if ($user->isManager()) {
            $query->whereHas('user', fn($q) => $q->where('department_id', $user->department_id));
        }

        if ($request->filled('department_id')) {
            $query->whereHas('user', fn($q) => $q->where('department_id', $request->department_id));
        }

        $attendances = $query->get();
        $departments = \App\Models\Department::active()->get();

        return view('attendance.department', compact('attendances', 'departments', 'date'));
    }
}
