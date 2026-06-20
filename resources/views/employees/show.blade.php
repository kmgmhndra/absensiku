<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Detail Karyawan</h2></x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="page-header">
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">← Kembali</a>
            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-primary">Edit</a>
        </div>

        {{-- Profile Card --}}
        <div class="bg-gradient-to-br from-blue-600 to-violet-700 rounded-2xl shadow-xl p-8 text-white mb-6">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-3xl font-bold">
                    {{ substr($employee->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold">{{ $employee->name }}</h2>
                    <p class="text-blue-200">{{ $employee->employee_id }} • {{ $employee->position?->name }}</p>
                    <p class="text-blue-200">{{ $employee->department?->name }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="stats-card stats-success">
                <p class="text-sm text-gray-500">Hadir Bulan Ini</p>
                <p class="text-3xl font-bold mt-1">{{ $monthlyStats['hadir'] }}</p>
            </div>
            <div class="stats-card stats-warning">
                <p class="text-sm text-gray-500">Terlambat</p>
                <p class="text-3xl font-bold text-amber-600 mt-1">{{ $monthlyStats['terlambat'] }}</p>
            </div>
            <div class="stats-card stats-primary">
                <p class="text-sm text-gray-500">Total Jam Kerja</p>
                <p class="text-3xl font-bold mt-1">{{ $monthlyStats['total_jam'] }}j</p>
            </div>
        </div>

        {{-- Info --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Pribadi</h3>
                <dl class="space-y-3">
                    <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd class="font-medium">{{ $employee->email }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Telepon</dt><dd class="font-medium">{{ $employee->phone ?? '-' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Tanggal Bergabung</dt><dd class="font-medium">{{ $employee->join_date?->format('d M Y') ?? '-' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Role</dt><dd><span class="badge bg-blue-100 text-blue-700 capitalize">{{ $employee->role }}</span></dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd><span class="badge {{ $employee->status_badge }}">{{ ucfirst($employee->status) }}</span></dd></div>
                </dl>
            </div>
        </div>

        {{-- Recent Attendance --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">Riwayat Absensi Terbaru</h3>
            </div>
            <table class="data-table">
                <thead><tr><th>Tanggal</th><th>Shift</th><th>Clock In</th><th>Clock Out</th><th>Status</th><th>Jam Kerja</th></tr></thead>
                <tbody>
                    @forelse($recentAttendances as $att)
                        <tr>
                            <td class="font-medium">{{ $att->date->translatedFormat('D, d M') }}</td>
                            <td>
                                @if($att->shiftAssignment?->shift)
                                    <span class="shift-badge text-white" style="background-color: {{ $att->shiftAssignment->shift->color }}">{{ $att->shiftAssignment->shift->code }}</span>
                                @endif
                            </td>
                            <td class="font-mono">{{ $att->clock_in?->format('H:i') ?? '-' }}</td>
                            <td class="font-mono">{{ $att->clock_out?->format('H:i') ?? '-' }}</td>
                            <td>
                                @if($att->clock_in_status === 'on_time')<span class="badge bg-emerald-100 text-emerald-700">Tepat</span>
                                @elseif($att->clock_in_status === 'late')<span class="badge bg-amber-100 text-amber-700">Telat {{ $att->late_minutes }}m</span>
                                @else <span class="badge bg-red-100 text-red-700">Sangat Telat</span>@endif
                            </td>
                            <td class="font-semibold">{{ $att->formatted_working_hours }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-8 text-gray-400">Belum ada riwayat</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
