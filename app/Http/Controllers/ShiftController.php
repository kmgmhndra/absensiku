<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::withCount('assignments')->get();
        return view('shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('shifts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:shifts,code',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'is_overnight' => 'boolean',
            'break_duration_minutes' => 'required|integer|min:0',
            'grace_period_minutes' => 'required|integer|min:0',
            'color' => 'required|string|max:7',
        ]);

        $validated['is_overnight'] = $request->boolean('is_overnight');

        Shift::create($validated);

        return redirect()->route('shifts.index')->with('success', 'Shift berhasil ditambahkan.');
    }

    public function edit(Shift $shift)
    {
        return view('shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:shifts,code,' . $shift->id,
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'is_overnight' => 'boolean',
            'break_duration_minutes' => 'required|integer|min:0',
            'grace_period_minutes' => 'required|integer|min:0',
            'color' => 'required|string|max:7',
            'is_active' => 'boolean',
        ]);

        $validated['is_overnight'] = $request->boolean('is_overnight');
        $validated['is_active'] = $request->boolean('is_active');

        $shift->update($validated);

        return redirect()->route('shifts.index')->with('success', 'Shift berhasil diperbarui.');
    }

    public function destroy(Shift $shift)
    {
        if ($shift->assignments()->exists()) {
            return back()->with('error', 'Shift tidak bisa dihapus karena masih memiliki jadwal terkait.');
        }

        $shift->delete();
        return redirect()->route('shifts.index')->with('success', 'Shift berhasil dihapus.');
    }
}
