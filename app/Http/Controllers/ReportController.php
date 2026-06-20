<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        $departmentId = $request->input('department_id');

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $query = User::active()->employees()
            ->with(['department', 'position']);

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        $employees = $query->get();
        $departments = Department::active()->get();

        // Build report data
        $reportData = [];
        foreach ($employees as $employee) {
            $attendances = $employee->attendances()
                ->betweenDates($startDate, $endDate)
                ->get();

            $reportData[] = [
                'employee' => $employee,
                'total_hadir' => $attendances->count(),
                'total_terlambat' => $attendances->whereIn('clock_in_status', ['late', 'very_late'])->count(),
                'total_lembur_menit' => $attendances->sum('overtime_minutes'),
                'total_pulang_awal' => $attendances->where('clock_out_status', 'early_leave')->count(),
                'total_jam_kerja' => round($attendances->sum('working_hours'), 1),
                'rata_rata_jam' => $attendances->count() > 0
                    ? round($attendances->sum('working_hours') / $attendances->count(), 1) : 0,
            ];
        }

        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[$i] = Carbon::create(null, $i)->translatedFormat('F');
        }

        $years = range(now()->year - 2, now()->year);

        return view('reports.index', compact(
            'reportData', 'departments', 'month', 'year',
            'months', 'years', 'startDate', 'endDate', 'departmentId'
        ));
    }

    /**
     * Export report to Excel
     */
    public function exportExcel(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        $departmentId = $request->input('department_id');

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $monthName = $startDate->translatedFormat('F Y');

        $query = User::active()->employees()->with(['department', 'position']);
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }
        $employees = $query->get();

        // Generate CSV (works without additional packages)
        $filename = "laporan_absensi_{$monthName}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($employees, $startDate, $endDate, $monthName) {
            $file = fopen('php://output', 'w');
            // BOM for UTF-8
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header
            fputcsv($file, ['Laporan Absensi - ' . $monthName]);
            fputcsv($file, []);
            fputcsv($file, [
                'No', 'ID Karyawan', 'Nama', 'Departemen', 'Jabatan',
                'Total Hadir', 'Terlambat', 'Lembur (menit)', 'Pulang Awal',
                'Total Jam Kerja', 'Rata-rata Jam/Hari'
            ]);

            $no = 1;
            foreach ($employees as $employee) {
                $attendances = $employee->attendances()
                    ->betweenDates($startDate, $endDate)
                    ->get();

                fputcsv($file, [
                    $no++,
                    $employee->employee_id,
                    $employee->name,
                    $employee->department?->name ?? '-',
                    $employee->position?->name ?? '-',
                    $attendances->count(),
                    $attendances->whereIn('clock_in_status', ['late', 'very_late'])->count(),
                    $attendances->sum('overtime_minutes'),
                    $attendances->where('clock_out_status', 'early_leave')->count(),
                    round($attendances->sum('working_hours'), 1),
                    $attendances->count() > 0
                        ? round($attendances->sum('working_hours') / $attendances->count(), 1) : 0,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export report to PDF (HTML-based)
     */
    public function exportPdf(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        $departmentId = $request->input('department_id');

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $query = User::active()->employees()->with(['department', 'position']);
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }
        $employees = $query->get();

        $reportData = [];
        foreach ($employees as $employee) {
            $attendances = $employee->attendances()
                ->betweenDates($startDate, $endDate)
                ->get();

            $reportData[] = [
                'employee' => $employee,
                'total_hadir' => $attendances->count(),
                'total_terlambat' => $attendances->whereIn('clock_in_status', ['late', 'very_late'])->count(),
                'total_lembur_menit' => $attendances->sum('overtime_minutes'),
                'total_pulang_awal' => $attendances->where('clock_out_status', 'early_leave')->count(),
                'total_jam_kerja' => round($attendances->sum('working_hours'), 1),
            ];
        }

        $department = $departmentId ? Department::find($departmentId) : null;

        return view('reports.pdf', compact('reportData', 'startDate', 'endDate', 'department'));
    }
}
