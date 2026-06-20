<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900">Jadwal Saya</h2>
    </x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Jadwal Shift Saya</h1>
            <p class="page-subtitle">{{ $monthStart->translatedFormat('F Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('my-schedule', ['month' => $monthOffset - 1]) }}" class="btn btn-secondary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Bulan Sebelumnya
            </a>
            <a href="{{ route('my-schedule', ['month' => 0]) }}" class="btn btn-primary">Bulan Ini</a>
            <a href="{{ route('my-schedule', ['month' => $monthOffset + 1]) }}" class="btn btn-secondary">
                Bulan Berikutnya
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        {{-- Desktop Grid View --}}
        <div class="hidden md:block p-6">
            <div class="overflow-x-auto pb-4">
                <div class="min-w-[700px]">
                    {{-- Hari dalam seminggu header --}}
                    <div class="grid grid-cols-7 gap-2 mb-2">
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                            <div class="text-center font-bold text-slate-500 text-sm py-2 bg-slate-50 rounded-lg">{{ $day }}</div>
                        @endforeach
                    </div>

                    {{-- Kalender Grid --}}
                    <div class="grid grid-cols-7 gap-2">
                        @php
                            // Cari hari mulai (1 untuk Senin, 7 untuk Minggu)
                            $firstDayOfWeek = $monthStart->dayOfWeekIso;
                            
                            // Tambahkan sel kosong untuk hari sebelum tanggal 1
                            for ($i = 1; $i < $firstDayOfWeek; $i++) {
                                echo '<div class="p-3 bg-transparent rounded-xl border border-transparent min-h-[100px]"></div>';
                            }
                        @endphp

                        @foreach($dates as $date)
                            @php
                                $daySchedule = $schedule->first(function($s) use ($date) {
                                    return $s->date->format('Y-m-d') === $date->format('Y-m-d');
                                });
                                $isToday = $date->isToday();
                                $isPast = $date->isPast() && !$isToday;
                            @endphp
                            <div class="relative flex flex-col p-3 bg-white rounded-xl border {{ $isToday ? 'border-blue-400 ring-2 ring-blue-100 bg-blue-50/30' : 'border-slate-200' }} min-h-[100px] transition-all {{ $isPast ? 'opacity-50 bg-slate-50/50' : 'hover:border-slate-300' }}">
                                
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-sm font-semibold {{ $isToday ? 'text-white bg-blue-600 w-6 h-6 rounded-md flex items-center justify-center -mt-1 -ml-1' : 'text-slate-500' }}">
                                        {{ $date->format('j') }}
                                    </span>
                                </div>

                                @if($daySchedule && $daySchedule->shift)
                                    <div class="flex-1 flex flex-col justify-end">
                                        <div class="flex items-center justify-center gap-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-200 py-1.5 px-2 rounded-md shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $daySchedule->shift->color }}"></span>
                                            <span class="truncate">{{ $daySchedule->shift->code }}</span>
                                        </div>
                                        <div class="text-[10px] text-slate-400 text-center mt-1 font-medium">
                                            {{ Carbon\Carbon::parse($daySchedule->shift->start_time)->format('H:i') }} - {{ Carbon\Carbon::parse($daySchedule->shift->end_time)->format('H:i') }}
                                        </div>

                                        @if($daySchedule->attendance)
                                            <div class="mt-1.5 text-center text-[10px] font-medium text-emerald-600">
                                                • Hadir
                                            </div>
                                        @elseif($isPast)
                                            <div class="mt-1.5 text-center text-[10px] font-medium text-rose-500">
                                                • Alfa
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="flex-1 flex flex-col justify-end">
                                        <div class="text-xs font-medium text-slate-400 text-center py-1.5 px-2 border border-dashed border-slate-200 rounded-md">
                                            Libur
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Mobile 2-Column Grid View --}}
        <div class="block md:hidden p-4 border-t border-slate-100 bg-slate-50/50">
            <div class="grid grid-cols-2 gap-3">
                @foreach($dates as $date)
                    @php
                        $daySchedule = $schedule->first(function($s) use ($date) {
                            return $s->date->format('Y-m-d') === $date->format('Y-m-d');
                        });
                        $isToday = $date->isToday();
                        $isPast = $date->isPast() && !$isToday;
                    @endphp
                    
                    <div class="flex flex-col p-3 rounded-xl border {{ $isToday ? 'border-blue-400 shadow-sm bg-blue-50/20 ring-1 ring-blue-200' : 'border-slate-200 bg-white' }} {{ $isPast ? 'opacity-60' : '' }}">
                        {{-- Header: Tanggal --}}
                        <div class="flex justify-between items-center mb-2 pb-2 border-b {{ $isToday ? 'border-blue-100' : 'border-slate-100' }}">
                            <div class="flex flex-col">
                                <span class="text-[9px] uppercase font-bold tracking-wider {{ $isToday ? 'text-blue-500' : 'text-slate-400' }}">{{ $date->translatedFormat('D') }}</span>
                                <span class="text-lg font-bold leading-none mt-0.5 {{ $isToday ? 'text-blue-700' : 'text-slate-700' }}">{{ $date->format('d') }}</span>
                            </div>
                            @if($daySchedule && $daySchedule->attendance)
                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-600">HADIR</span>
                            @elseif($daySchedule && $isPast)
                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-rose-50 text-rose-600">ALFA</span>
                            @endif
                        </div>
                        
                        {{-- Body: Shift Info --}}
                        <div class="flex-1 flex flex-col justify-center">
                            @if($daySchedule && $daySchedule->shift)
                                <div class="flex items-center gap-1.5 mb-1">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $daySchedule->shift->color }}"></span>
                                    <span class="font-bold text-xs text-slate-800 truncate">{{ $daySchedule->shift->code }}</span>
                                </div>
                                <div class="text-[10px] text-slate-500">
                                    {{ Carbon\Carbon::parse($daySchedule->shift->start_time)->format('H:i') }} - {{ Carbon\Carbon::parse($daySchedule->shift->end_time)->format('H:i') }}
                                </div>
                            @else
                                <span class="text-xs font-medium text-slate-400 italic">Libur</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
