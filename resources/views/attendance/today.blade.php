<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900">Clock In / Clock Out</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto" x-data="attendanceClock()">
        {{-- Main Clock Card --}}
        <div class="bg-gradient-to-br from-slate-800 via-slate-900 to-slate-950 rounded-3xl shadow-2xl p-8 text-white mb-8 relative overflow-hidden animate-slide-up">
            {{-- Decorative --}}
            <div class="absolute top-0 right-0 w-80 h-80 bg-blue-500/10 rounded-full -translate-y-1/3 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-violet-500/10 rounded-full translate-y-1/2 -translate-x-1/4"></div>

            <div class="relative z-10">
                {{-- Digital Clock --}}
                <div class="text-center mb-8">
                    <p class="text-7xl font-bold font-mono tracking-wider"
                       x-text="currentTime">--:--:--</p>
                    <p class="text-slate-400 mt-2 text-lg" x-text="currentDate"></p>
                </div>

                {{-- Shift Info --}}
                @if($todayShift)
                    <div class="flex justify-center mb-8">
                        <div class="inline-flex items-center gap-3 px-6 py-3 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <div class="w-4 h-4 rounded-full shadow-lg" style="background-color: {{ $todayShift->shift->color }}"></div>
                            <span class="font-semibold">{{ $todayShift->shift->name }}</span>
                            <span class="text-slate-300">|</span>
                            <span class="text-slate-300">{{ $todayShift->shift->time_range }} WITA</span>
                        </div>
                    </div>
                @else
                    <div class="text-center mb-8">
                        <div class="inline-flex items-center gap-2 px-6 py-3 bg-amber-500/20 border border-amber-500/30 rounded-2xl text-amber-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                            <span class="font-medium">Tidak ada jadwal shift hari ini</span>
                        </div>
                    </div>
                @endif

                {{-- Geolocation Status --}}
                <div class="flex justify-center mb-8">
                    <div class="px-6 py-3 rounded-2xl text-sm font-medium"
                         :class="{
                             'bg-emerald-500/20 border border-emerald-500/30 text-emerald-300': locationStatus === 'in_range',
                             'bg-red-500/20 border border-red-500/30 text-red-300': locationStatus === 'out_of_range',
                             'bg-blue-500/20 border border-blue-500/30 text-blue-300': locationStatus === 'loading',
                             'bg-amber-500/20 border border-amber-500/30 text-amber-300': locationStatus === 'error'
                         }">
                        <div class="flex items-center gap-2">
                            <template x-if="locationStatus === 'loading'">
                                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </template>
                            <template x-if="locationStatus === 'in_range'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </template>
                            <template x-if="locationStatus === 'out_of_range'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            </template>
                            <template x-if="locationStatus === 'error'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                            </template>
                            <span x-text="locationMessage"></span>
                            <template x-if="distance > 0">
                                <span class="opacity-75" x-text="'(' + Math.round(distance) + 'm)'"></span>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Clock In / Clock Out Buttons --}}
                <div class="flex justify-center gap-4">
                    @if(!$todayAttendance)
                        {{-- Clock In Button --}}
                        <form method="POST" action="{{ route('attendance.clock-in') }}" @submit="handleSubmit($event)" id="clockInForm">
                            @csrf
                            <input type="hidden" name="latitude" :value="latitude">
                            <input type="hidden" name="longitude" :value="longitude">
                            <div class="mb-4">
                                <textarea name="notes" placeholder="Catatan (opsional)" rows="2"
                                    class="w-full bg-white/10 border border-white/20 rounded-xl text-white placeholder-slate-400 text-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                            <button type="submit"
                                :disabled="locationStatus !== 'in_range' || isSubmitting"
                                class="w-full px-10 py-4 bg-gradient-to-r from-emerald-500 to-green-500 text-white rounded-2xl font-bold text-lg shadow-2xl shadow-emerald-500/30 hover:shadow-emerald-500/50 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed transform hover:scale-[1.02] active:scale-[0.98]">
                                <div class="flex items-center justify-center gap-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                    <span x-text="isSubmitting ? 'Memproses...' : 'CLOCK IN'"></span>
                                </div>
                            </button>
                        </form>
                    @elseif(!$todayAttendance->has_clocked_out)
                        {{-- Already Clocked In Info --}}
                        <div class="text-center w-full">
                            <div class="mb-4 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-2xl">
                                <p class="text-emerald-300 font-semibold">✓ Clock-In: {{ $todayAttendance->clock_in->format('H:i:s') }}</p>
                                @if($todayAttendance->clock_in_status !== 'on_time')
                                    <p class="text-amber-300 text-sm mt-1">Terlambat {{ $todayAttendance->late_minutes }} menit</p>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('attendance.clock-out') }}" @submit="handleSubmit($event)">
                                @csrf
                                <input type="hidden" name="latitude" :value="latitude">
                                <input type="hidden" name="longitude" :value="longitude">
                                <div class="mb-4">
                                    <textarea name="notes" placeholder="Catatan clock-out (opsional)" rows="2"
                                        class="w-full bg-white/10 border border-white/20 rounded-xl text-white placeholder-slate-400 text-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                                </div>
                                <button type="submit"
                                    :disabled="locationStatus !== 'in_range' || isSubmitting"
                                    class="w-full px-10 py-4 bg-gradient-to-r from-red-500 to-rose-500 text-white rounded-2xl font-bold text-lg shadow-2xl shadow-red-500/30 hover:shadow-red-500/50 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed transform hover:scale-[1.02] active:scale-[0.98]">
                                    <div class="flex items-center justify-center gap-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        <span x-text="isSubmitting ? 'Memproses...' : 'CLOCK OUT'"></span>
                                    </div>
                                </button>
                            </form>
                        </div>
                    @else
                        {{-- Already completed --}}
                        <div class="text-center w-full">
                            <div class="p-6 bg-emerald-500/20 border border-emerald-500/30 rounded-2xl">
                                <svg class="w-16 h-16 mx-auto text-emerald-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <h3 class="text-xl font-bold text-emerald-300">Absensi Hari Ini Selesai!</h3>
                                <div class="mt-4 grid grid-cols-3 gap-4 text-center">
                                    <div>
                                        <p class="text-sm text-slate-400">Clock In</p>
                                        <p class="text-lg font-bold text-white">{{ $todayAttendance->clock_in->format('H:i') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-slate-400">Clock Out</p>
                                        <p class="text-lg font-bold text-white">{{ $todayAttendance->clock_out->format('H:i') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-slate-400">Jam Kerja</p>
                                        <p class="text-lg font-bold text-white">{{ $todayAttendance->formatted_working_hours }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Info Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    </div>
                    <h4 class="font-semibold text-gray-900">Lokasi Kantor</h4>
                </div>
                <p class="text-sm text-gray-500">{{ $officeAddress }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h4 class="font-semibold text-gray-900">Radius Absensi</h4>
                </div>
                <p class="text-sm text-gray-500">Maks. <strong>{{ $allowedRadius }}m</strong> dari kantor</p>
            </div>
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-5">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h4 class="font-semibold text-gray-900">Anti Kecurangan</h4>
                </div>
                <p class="text-sm text-gray-500">GPS, IP, & perangkat dicatat otomatis</p>
            </div>
        </div>
    </div>

    <script>
        function attendanceClock() {
            return {
                currentTime: '--:--:--',
                currentDate: '',
                latitude: null,
                longitude: null,
                distance: 0,
                locationStatus: 'loading',
                locationMessage: 'Mengambil lokasi...',
                isSubmitting: false,
                officeLat: {{ $officeLat ?? 0 }},
                officeLng: {{ $officeLng ?? 0 }},
                allowedRadius: {{ $allowedRadius ?? 200 }},

                init() {
                    // Update clock every second
                    setInterval(() => {
                        const now = new Date();
                        this.currentTime = now.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit', second: '2-digit'});
                        this.currentDate = now.toLocaleDateString('id-ID', {weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'});
                    }, 1000);

                    // Get geolocation
                    this.getLocation();
                    // Refresh location every 10 seconds
                    setInterval(() => this.getLocation(), 10000);
                },

                getLocation() {
                    if (!navigator.geolocation) {
                        this.locationStatus = 'error';
                        this.locationMessage = 'Browser tidak mendukung geolocation';
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.latitude = position.coords.latitude;
                            this.longitude = position.coords.longitude;
                            this.distance = this.calculateDistance(
                                this.latitude, this.longitude,
                                this.officeLat, this.officeLng
                            );

                            if (this.distance <= this.allowedRadius) {
                                this.locationStatus = 'in_range';
                                this.locationMessage = 'Anda berada dalam radius kantor';
                            } else {
                                this.locationStatus = 'out_of_range';
                                this.locationMessage = 'Anda di luar radius kantor';
                            }
                        },
                        (error) => {
                            this.locationStatus = 'error';
                            switch (error.code) {
                                case error.PERMISSION_DENIED:
                                    this.locationMessage = 'Izin lokasi ditolak. Aktifkan GPS.';
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    this.locationMessage = 'Lokasi tidak tersedia';
                                    break;
                                default:
                                    this.locationMessage = 'Gagal mengambil lokasi';
                            }
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                },

                calculateDistance(lat1, lon1, lat2, lon2) {
                    const R = 6371000;
                    const dLat = this.deg2rad(lat2 - lat1);
                    const dLon = this.deg2rad(lon2 - lon1);
                    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                              Math.cos(this.deg2rad(lat1)) * Math.cos(this.deg2rad(lat2)) *
                              Math.sin(dLon/2) * Math.sin(dLon/2);
                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                    return R * c;
                },

                deg2rad(deg) {
                    return deg * (Math.PI/180);
                },

                handleSubmit(event) {
                    if (this.locationStatus !== 'in_range') {
                        event.preventDefault();
                        return;
                    }
                    this.isSubmitting = true;
                }
            }
        }
    </script>
</x-app-layout>
