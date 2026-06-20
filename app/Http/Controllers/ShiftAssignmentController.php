<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\ShiftAssignment;
use App\Models\User;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ShiftAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $weekOffset = $request->integer('week', 0);
        $weekStart = Carbon::now()->startOfWeek()->addWeeks($weekOffset);
        $weekEnd = $weekStart->copy()->endOfWeek();

        $query = User::active()->employees()->with(['department', 'position']);

        if ($user->isManager()) {
            $query->where('department_id', $user->department_id);
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query->get();
        $employeeIds = $employees->pluck('id');

        $assignments = ShiftAssignment::with('shift')
            ->whereIn('user_id', $employeeIds)
            ->whereBetween('date', [$weekStart, $weekEnd])
            ->get()
            ->groupBy(['user_id', function ($item) {
                return $item->date->format('Y-m-d');
            }]);

        $shifts = Shift::active()->get();
        $departments = Department::active()->get();
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = $weekStart->copy()->addDays($i);
        }

        return view('schedules.index', compact(
            'employees', 'assignments', 'shifts', 'departments',
            'dates', 'weekStart', 'weekEnd', 'weekOffset'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'shift_id' => 'required|exists:shifts,id',
            'date' => 'required|date',
        ]);

        ShiftAssignment::updateOrCreate(
            ['user_id' => $validated['user_id'], 'date' => $validated['date']],
            ['shift_id' => $validated['shift_id'], 'status' => 'scheduled']
        );

        return back()->with('success', 'Jadwal shift berhasil disimpan.');
    }

    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'shift_id' => 'required|exists:shifts,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $count = 0;

        while ($start->lte($end)) {
            foreach ($validated['user_ids'] as $userId) {
                ShiftAssignment::updateOrCreate(
                    ['user_id' => $userId, 'date' => $start->format('Y-m-d')],
                    ['shift_id' => $validated['shift_id'], 'status' => 'scheduled']
                );
                $count++;
            }
            $start->addDay();
        }

        return back()->with('success', "Berhasil mengatur {$count} jadwal shift.");
    }

    public function destroy(ShiftAssignment $shiftAssignment)
    {
        if ($shiftAssignment->attendance) {
            return back()->with('error', 'Tidak bisa menghapus jadwal yang sudah memiliki data absensi.');
        }

        $shiftAssignment->delete();
        return back()->with('success', 'Jadwal shift berhasil dihapus.');
    }

    /**
     * My Schedule (employee view)
     */
    public function mySchedule(Request $request)
    {
        $user = $request->user();
        $monthOffset = $request->integer('month', 0);
        $monthStart = Carbon::now()->startOfMonth()->addMonths($monthOffset);
        $monthEnd = $monthStart->copy()->endOfMonth();

        $schedule = $user->shiftAssignments()
            ->with(['shift', 'attendance'])
            ->whereBetween('date', [$monthStart->format('Y-m-d'), $monthEnd->format('Y-m-d')])
            ->orderBy('date')
            ->get();

        $dates = [];
        $daysInMonth = $monthStart->daysInMonth;
        for ($i = 0; $i < $daysInMonth; $i++) {
            $dates[] = $monthStart->copy()->addDays($i);
        }

        return view('schedules.my-schedule', compact('schedule', 'dates', 'monthStart', 'monthEnd', 'monthOffset'));
    }
}
