<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['department', 'position']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $employees = $query->orderBy('name')->paginate(15);
        $departments = Department::active()->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        $departments = Department::active()->with('positions')->get();
        return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'employee_id' => 'required|string|max:20|unique:users,employee_id',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'role' => 'required|in:admin,manager,employee',
            'phone' => 'nullable|string|max:20',
            'join_date' => 'required|date',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = 'active';
        $validated['email_verified_at'] = now();

        User::create($validated);

        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show(User $employee)
    {
        $employee->load(['department', 'position']);

        $recentAttendances = $employee->attendances()
            ->with('shiftAssignment.shift')
            ->orderByDesc('date')
            ->take(10)
            ->get();

        $monthlyStats = $this->getMonthlyStats($employee);

        return view('employees.show', compact('employee', 'recentAttendances', 'monthlyStats'));
    }

    public function edit(User $employee)
    {
        $departments = Department::active()->with('positions')->get();
        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->id,
            'employee_id' => 'required|string|max:20|unique:users,employee_id,' . $employee->id,
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'role' => 'required|in:admin,manager,employee',
            'phone' => 'nullable|string|max:20',
            'join_date' => 'required|date',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => ['confirmed', Rules\Password::defaults()]]);
            $validated['password'] = Hash::make($request->password);
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(User $employee)
    {
        if ($employee->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Tidak bisa menghapus satu-satunya admin.');
        }

        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil dihapus.');
    }

    private function getMonthlyStats(User $employee): array
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $attendances = $employee->attendances()
            ->betweenDates($monthStart, $monthEnd)
            ->get();

        return [
            'hadir' => $attendances->count(),
            'terlambat' => $attendances->whereIn('clock_in_status', ['late', 'very_late'])->count(),
            'lembur_menit' => $attendances->sum('overtime_minutes'),
            'total_jam' => round($attendances->sum('working_hours'), 1),
        ];
    }
}
