<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900">Dashboard Saya</h2>
    </x-slot>

    {{-- Greeting --}}
    <div class="mb-8 animate-fade-in">
        <h1 class="text-2xl font-bold text-gray-900">
            Selamat {{ now()->hour < 12 ? 'Pagi' : (now()->hour < 17 ? 'Siang' : 'Malam') }}, {{ $user->name }} 👋
        </h1>
        <p class="text-gray-500 mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Clock In/Out Card --}}
        <div class="lg:col-span-2 bg-gradient-to-br from-blue-600 via-blue-700 to-violet-700 rounded-2xl shadow-xl p-8 text-white relative overflow-hidden animate-slide-up">
            {{-- Background decoration --}}
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/3 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/4"></div>

            <div class="relative z-10">
                {{-- Real-time Clock --}}
                <div x-data="{ time: '', date: '' }"
                     x-init="setInterval(() => {
                         time = new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit', second: '2-digit'});
                         date = new Date().toLocaleDateString('id-ID', {weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'});
                     }, 1000)">
                    <p class="text-5xl font-bold font-mono tracking-wider" x-text="time">--:--:--</p>
                    <p class="text-blue-200 mt-1" x-text="date"></p>
                </div>

                {{-- Shift Info --}}
                <div class="mt-6 p-4 bg-white/10 backdrop-blur-sm rounded-xl">
                    @if($todayShift)
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full" style="background-color: {{ $todayShift->shift->color }}"></div>
                            <div>
                                <p class="font-semibold">{{ $todayShift->shift->name }}</p>
                                <p class="text-sm text-blue-200">{{ $todayShift->shift->time_range }} WIB</p>
                            </div>
                        </div>
                    @else
                        <p class="text-blue-200">Tidak ada jadwal shift hari ini</p>
                    @endif
                </div>

                {{-- Status & Action --}}
                <div class="mt-6 flex items-center gap-4">
                    @if(!$todayAttendance)
                        <a href="{{ route('attendance.today') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-blue-700 rounded-xl font-bold hover:bg-blue-50 transition-all shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Clock In Sekarang
                        </a>
                        <span class="badge bg-red-500/20 text-red-200 border border-red-400/30">Belum Clock-In</span>
                    @elseif(!$todayAttendance->has_clocked_out)
                        <a href="{{ route('attendance.today') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-500 text-white rounded-xl font-bold hover:bg-emerald-600 transition-all shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Clock Out
                        </a>
                        <span class="badge bg-green-500/20 text-green-200 border border-green-400/30">
                            ✓ Clock-In: {{ $todayAttendance->clock_in->format('H:i') }}
                        </span>
                    @else
                        <span class="badge bg-green-500/20 text-green-200 border border-green-400/30 text-base px-4 py-2">
                            ✓ Selesai — {{ $todayAttendance->clock_in->format('H:i') }} s/d {{ $todayAttendance->clock_out->format('H:i') }}
                            ({{ $todayAttendance->formatted_working_hours }})
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Monthly Stats --}}
        <div class="space-y-4">
            <div class="stats-card stats-success animate-slide-up" style="animation-delay: 0.1s">
                <p class="text-sm text-gray-500 font-medium">Hadir Bulan Ini</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $monthlyStats['hadir'] }} <span class="text-base text-gray-400 font-normal">hari</span></p>
            </div>
            <div class="stats-card stats-warning animate-slide-up" style="animation-delay: 0.2s">
                <p class="text-sm text-gray-500 font-medium">Terlambat</p>
                <p class="text-3xl font-bold text-amber-600 mt-1">{{ $monthlyStats['terlambat'] }} <span class="text-base text-gray-400 font-normal">kali</span></p>
            </div>
            <div class="stats-card stats-violet animate-slide-up" style="animation-delay: 0.3s">
                <p class="text-sm text-gray-500 font-medium">Total Jam Kerja</p>
                <p class="text-3xl font-bold text-violet-600 mt-1">{{ $monthlyStats['total_jam'] }} <span class="text-base text-gray-400 font-normal">jam</span></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Weekly Schedule --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Jadwal Minggu Ini</h3>
                <a href="{{ route('my-schedule') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat Semua →</a>
            </div>
            <div class="space-y-2">
                @forelse($weeklySchedule as $schedule)
                    <div class="flex items-center gap-3 p-3 rounded-xl {{ $schedule->date->isToday() ? 'bg-blue-50 border border-blue-200' : 'hover:bg-gray-50' }} transition-colors">
                        <div class="w-12 text-center flex-shrink-0">
                            <p class="text-xs font-medium text-gray-400 uppercase">{{ $schedule->date->translatedFormat('D') }}</p>
                            <p class="text-lg font-bold {{ $schedule->date->isToday() ? 'text-blue-600' : 'text-gray-900' }}">{{ $schedule->date->format('d') }}</p>
                        </div>
                        <div class="flex-1">
                            <span class="shift-badge text-white" style="background-color: {{ $schedule->shift->color }}">
                                {{ $schedule->shift->name }}
                            </span>
                            <p class="text-xs text-gray-500 mt-1">{{ $schedule->shift->time_range }} WIB</p>
                        </div>
                        @if($schedule->date->isToday())
                            <span class="badge bg-blue-100 text-blue-700">Hari Ini</span>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-400">
                        <p class="text-sm">Belum ada jadwal minggu ini</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Attendance --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Riwayat Kehadiran</h3>
            <div class="space-y-2">
                @forelse($recentAttendances as $att)
                    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                        <div class="w-12 text-center flex-shrink-0">
                            <p class="text-xs font-medium text-gray-400 uppercase">{{ $att->date->translatedFormat('D') }}</p>
                            <p class="text-lg font-bold text-gray-900">{{ $att->date->format('d') }}</p>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $att->clock_in?->format('H:i') ?? '-' }} — {{ $att->clock_out?->format('H:i') ?? '-' }}
                                </span>
                                @if($att->shiftAssignment?->shift)
                                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $att->shiftAssignment->shift->color }}"></span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500">{{ $att->formatted_working_hours }} kerja</p>
                        </div>
                        @if($att->clock_in_status === 'on_time')
                            <span class="badge bg-emerald-100 text-emerald-700">Tepat Waktu</span>
                        @elseif($att->clock_in_status === 'late')
                            <span class="badge bg-amber-100 text-amber-700">Telat {{ $att->late_minutes }}m</span>
                        @elseif($att->clock_in_status === 'very_late')
                            <span class="badge bg-red-100 text-red-700">Telat {{ $att->late_minutes }}m</span>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-400">
                        <p class="text-sm">Belum ada riwayat kehadiran</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
