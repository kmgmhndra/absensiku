<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900">Riwayat Absensi</h2>
    </x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Riwayat Absensi</h1>
            <p class="page-subtitle">Catatan kehadiran Anda</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 mb-6">
        <form method="GET" action="{{ route('attendance.history') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="on_time" {{ request('status') === 'on_time' ? 'selected' : '' }}>Tepat Waktu</option>
                    <option value="late" {{ request('status') === 'late' ? 'selected' : '' }}>Terlambat</option>
                    <option value="very_late" {{ request('status') === 'very_late' ? 'selected' : '' }}>Sangat Terlambat</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn btn-primary flex-1">Filter</button>
                <a href="{{ route('attendance.history') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Status</th>
                        <th>Jam Kerja</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td>
                                <div class="font-medium text-gray-900">{{ $att->date->translatedFormat('D, d M Y') }}</div>
                            </td>
                            <td>
                                @if($att->shiftAssignment?->shift)
                                    <span class="shift-badge text-white" style="background-color: {{ $att->shiftAssignment->shift->color }}">
                                        {{ $att->shiftAssignment->shift->code }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="font-mono font-semibold text-gray-900">{{ $att->clock_in?->format('H:i:s') ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="font-mono font-semibold text-gray-900">{{ $att->clock_out?->format('H:i:s') ?? '-' }}</span>
                            </td>
                            <td>
                                @if($att->clock_in_status === 'on_time')
                                    <span class="badge bg-emerald-100 text-emerald-700">Tepat Waktu</span>
                                @elseif($att->clock_in_status === 'late')
                                    <span class="badge bg-amber-100 text-amber-700">Telat {{ $att->late_minutes }}m</span>
                                @elseif($att->clock_in_status === 'very_late')
                                    <span class="badge bg-red-100 text-red-700">Sangat Telat {{ $att->late_minutes }}m</span>
                                @endif
                            </td>
                            <td>
                                <span class="font-semibold text-gray-900">{{ $att->formatted_working_hours }}</span>
                            </td>
                            <td class="max-w-xs">
                                @if($att->overtime_minutes > 0)
                                    <span class="badge bg-violet-100 text-violet-700">Lembur {{ $att->overtime_minutes }}m</span>
                                @endif
                                @if($att->clock_out_status === 'early_leave')
                                    <span class="badge bg-orange-100 text-orange-700">Pulang Awal</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p>Belum ada data absensi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attendances->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
