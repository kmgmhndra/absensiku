<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::with('department')
            ->withCount('users')
            ->get()
            ->groupBy('department_id');

        $departments = Department::active()->get();

        return view('positions.index', compact('positions', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string|max:500',
        ]);

        Position::create($validated);

        return back()->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string|max:500',
        ]);

        $position->update($validated);

        return back()->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Position $position)
    {
        if ($position->users()->exists()) {
            return back()->with('error', 'Jabatan tidak bisa dihapus karena masih memiliki karyawan.');
        }

        $position->delete();
        return back()->with('success', 'Jabatan berhasil dihapus.');
    }

    /**
     * Get positions by department (AJAX)
     */
    public function byDepartment(Department $department)
    {
        return response()->json(
            $department->positions()->select('id', 'name')->get()
        );
    }
}
