<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900">Dashboard</h2>
    </x-slot>

    {{-- Greeting --}}
    <div class="mb-8 animate-fade-in">
        <h1 class="text-2xl font-bold text-gray-900">
            Selamat {{ now()->hour < 12 ? 'Pagi' : (now()->hour < 17 ? 'Siang' : 'Malam') }}, {{ $user->name }} 👋
        </h1>
        <p class="text-gray-500 mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
        <div class="stats-card stats-primary animate-slide-up" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Karyawan</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalEmployees }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="stats-card stats-success animate-slide-up" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Hadir Hari Ini</p>
                    <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $totalHadir }}</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="stats-card stats-warning animate-slide-up" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Terlambat</p>
                    <p class="text-3xl font-bold text-amber-600 mt-1">{{ $totalTerlambat }}</p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="stats-card stats-danger animate-slide-up" style="animation-delay: 0.4s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Tidak Hadir</p>
                    <p class="text-3xl font-bold text-red-600 mt-1">{{ $totalAlfa }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="stats-card stats-info animate-slide-up" style="animation-delay: 0.5s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Cuti/Izin</p>
                    <p class="text-3xl font-bold text-cyan-600 mt-1">{{ $totalCuti }}</p>
                </div>
                <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>

        <div class="stats-card stats-violet animate-slide-up" style="animation-delay: 0.6s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Lembur</p>
                    <p class="text-3xl font-bold text-violet-600 mt-1">{{ $totalLembur }}</p>
                </div>
                <div class="w-12 h-12 bg-violet-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
        {{-- Weekly Chart --}}
        <div class="{{ auth()->user()->isAdmin() ? 'xl:col-span-2' : 'xl:col-span-3' }} bg-white rounded-2xl shadow-md border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Kehadiran Minggu Ini</h3>
            <div class="space-y-3">
                @foreach($weeklyData as $day)
                    <div class="flex items-center gap-4">
                        <div class="w-16 text-sm font-medium text-gray-600">{{ $day['day'] }} <span class="text-gray-400">{{ $day['date'] }}</span></div>
                        <div class="flex-1 flex items-center gap-2">
                            <div class="flex-1 bg-gray-100 rounded-full h-6 overflow-hidden">
                                @php $pct = $totalEmployees > 0 ? ($day['hadir'] / $totalEmployees * 100) : 0; @endphp
                                <div class="h-full bg-gradient-to-r from-blue-500 to-emerald-500 rounded-full transition-all duration-500 flex items-center justify-end pr-2"
                                     style="width: {{ max($pct, 5) }}%">
                                    <span class="text-xs font-bold text-white">{{ $day['hadir'] }}</span>
                                </div>
                            </div>
                            @if($day['terlambat'] > 0)
                                <span class="badge bg-amber-100 text-amber-800">{{ $day['terlambat'] }} terlambat</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if(auth()->user()->isAdmin())
        {{-- Pending Leave Requests --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Pengajuan Cuti</h3>
                <a href="{{ route('admin.leave-requests.manage') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat Semua →</a>
            </div>
            @forelse($pendingLeaves as $leave)
                <div class="flex items-start gap-3 py-3 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                    <div class="w-8 h-8 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                        {{ substr($leave->user->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $leave->user->name }}</p>
                        <p class="text-xs text-gray-500">{{ $leave->type_labels }} • {{ $leave->total_days }} hari</p>
                        <p class="text-xs text-gray-400">{{ $leave->start_date->format('d/m') }} - {{ $leave->end_date->format('d/m/Y') }}</p>
                    </div>
                    <span class="badge bg-yellow-100 text-yellow-800">Pending</span>
                </div>
            @empty
                <div class="text-center py-8 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm">Tidak ada pengajuan pending</p>
                </div>
            @endforelse
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        {{-- Not Clocked In --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Belum Clock-In Hari Ini</h3>
            @forelse($notClockedIn as $emp)
                <div class="flex items-center gap-3 py-2.5 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                    <div class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center text-gray-600 text-xs font-bold">
                        {{ substr($emp->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $emp->name }}</p>
                        <p class="text-xs text-gray-500">{{ $emp->department?->name }} • {{ $emp->position?->name }}</p>
                    </div>
                    <span class="badge bg-red-100 text-red-700">Belum Hadir</span>
                </div>
            @empty
                <div class="text-center py-8 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm">Semua karyawan sudah hadir! 🎉</p>
                </div>
            @endforelse
        </div>

        {{-- Recent Attendance --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Aktivitas Terbaru</h3>
            @forelse($recentAttendances as $att)
                <div class="flex items-center gap-3 py-2.5 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center text-white text-xs font-bold">
                        {{ substr($att->user->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $att->user->name }}</p>
                        <p class="text-xs text-gray-500">
                            Clock-in: {{ $att->clock_in?->format('H:i') ?? '-' }}
                            @if($att->clock_out) → {{ $att->clock_out->format('H:i') }} @endif
                        </p>
                    </div>
                    @if($att->shiftAssignment?->shift)
                        <span class="shift-badge text-white" style="background-color: {{ $att->shiftAssignment->shift->color }}">
                            {{ $att->shiftAssignment->shift->name }}
                        </span>
                    @endif
                    @if($att->clock_in_status === 'late' || $att->clock_in_status === 'very_late')
                        <span class="badge bg-amber-100 text-amber-800">{{ $att->late_minutes }}m</span>
                    @endif
                </div>
            @empty
                <div class="text-center py-8 text-gray-400">
                    <p class="text-sm">Belum ada aktivitas hari ini</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
