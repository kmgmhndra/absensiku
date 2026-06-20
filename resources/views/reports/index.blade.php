<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Laporan</h2></x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Laporan Absensi</h1>
            <p class="page-subtitle">Periode: {{ $startDate->translatedFormat('F Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.reports.export-excel', ['month' => $month, 'year' => $year, 'department_id' => $departmentId]) }}" class="btn btn-success">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Excel
            </a>
            <a href="{{ route('admin.reports.export-pdf', ['month' => $month, 'year' => $year, 'department_id' => $departmentId]) }}" target="_blank" class="btn btn-danger">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Export PDF
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="form-label">Bulan</label>
                <select name="month" class="form-select">
                    @foreach($months as $m => $name)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Tahun</label>
                <select name="year" class="form-select">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Departemen</label>
                <select name="department_id" class="form-select">
                    <option value="">Semua</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn btn-primary w-full">Tampilkan</button>
            </div>
        </form>
    </div>

    {{-- Report Table --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Terlambat</th>
                        <th class="text-center">Lembur (m)</th>
                        <th class="text-center">Pulang Awal</th>
                        <th class="text-center">Total Jam</th>
                        <th class="text-center">Rata-rata/Hari</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $data['employee']->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $data['employee']->employee_id }}</p>
                                </div>
                            </td>
                            <td>{{ $data['employee']->department?->name ?? '-' }}</td>
                            <td class="text-center font-semibold text-emerald-600">{{ $data['total_hadir'] }}</td>
                            <td class="text-center">
                                @if($data['total_terlambat'] > 0)
                                    <span class="font-semibold text-amber-600">{{ $data['total_terlambat'] }}</span>
                                @else
                                    <span class="text-gray-400">0</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($data['total_lembur_menit'] > 0)
                                    <span class="font-semibold text-violet-600">{{ $data['total_lembur_menit'] }}</span>
                                @else
                                    <span class="text-gray-400">0</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($data['total_pulang_awal'] > 0)
                                    <span class="font-semibold text-orange-600">{{ $data['total_pulang_awal'] }}</span>
                                @else
                                    <span class="text-gray-400">0</span>
                                @endif
                            </td>
                            <td class="text-center font-bold text-gray-900">{{ $data['total_jam_kerja'] }}</td>
                            <td class="text-center font-semibold">{{ $data['rata_rata_jam'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center py-12 text-gray-400">Tidak ada data untuk periode ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
