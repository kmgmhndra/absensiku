<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Kelola Shift</h2></x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Kelola Shift</h1>
            <p class="page-subtitle">Atur jadwal shift kerja karyawan</p>
        </div>
        <a href="{{ route('admin.shifts.create') }}" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Shift
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($shifts as $shift)
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 animate-slide-up" style="animation-delay: {{ $loop->index * 0.1 }}s">
                <div class="h-2" style="background-color: {{ $shift->color }}"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ $shift->name }}</h3>
                            <span class="font-mono text-sm text-gray-500">{{ $shift->code }}</span>
                        </div>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white text-lg font-bold" style="background-color: {{ $shift->color }}20; color: {{ $shift->color }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">Jam Kerja</span>
                            <span class="font-bold text-gray-900">{{ $shift->time_range }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">Durasi Kerja</span>
                            <span class="font-semibold">{{ $shift->working_hours }} jam</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">Istirahat</span>
                            <span>{{ $shift->break_duration_minutes }} menit</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">Toleransi</span>
                            <span>{{ $shift->grace_period_minutes }} menit</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">Overnight</span>
                            <span>{!! $shift->is_overnight ? '<span class="badge bg-violet-100 text-violet-700">Ya</span>' : '<span class="badge bg-gray-100 text-gray-600">Tidak</span>' !!}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <span class="badge {{ $shift->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $shift->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.shifts.edit', $shift) }}" class="btn btn-ghost p-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
