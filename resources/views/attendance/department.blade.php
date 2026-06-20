<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900">Absensi Departemen</h2>
    </x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Kehadiran Departemen</h1>
            <p class="page-subtitle">{{ $date->translatedFormat('l, d F Y') }}</p>
        </div>
        <form method="GET" class="flex items-center gap-3">
            <select name="department_id" class="form-select w-48" onchange="this.form.submit()">
                <option value="">Semua Departemen</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="form-input w-44" onchange="this.form.submit()">
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th>Shift</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Status</th>
                        <th>Jam Kerja</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($att->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $att->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $att->user->employee_id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-gray-600">{{ $att->user->department?->name ?? '-' }}</td>
                            <td>
                                @if($att->shiftAssignment?->shift)
                                    <span class="shift-badge text-white" style="background-color: {{ $att->shiftAssignment->shift->color }}">{{ $att->shiftAssignment->shift->code }}</span>
                                @endif
                            </td>
                            <td class="font-mono font-semibold">{{ $att->clock_in?->format('H:i') ?? '-' }}</td>
                            <td class="font-mono font-semibold">{{ $att->clock_out?->format('H:i') ?? '-' }}</td>
                            <td>
                                @if($att->clock_in_status === 'on_time')
                                    <span class="badge bg-emerald-100 text-emerald-700">Tepat Waktu</span>
                                @elseif($att->clock_in_status === 'late')
                                    <span class="badge bg-amber-100 text-amber-700">Telat {{ $att->late_minutes }}m</span>
                                @else
                                    <span class="badge bg-red-100 text-red-700">Sangat Telat</span>
                                @endif
                            </td>
                            <td class="font-semibold">{{ $att->formatted_working_hours }}</td>
                            <td>
                                @if($att->clock_in_distance)
                                    <span class="text-xs {{ $att->clock_in_distance <= 200 ? 'text-emerald-600' : 'text-red-600' }}">
                                        {{ round($att->clock_in_distance) }}m
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-gray-400">Belum ada data absensi untuk tanggal ini</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
