<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900">Jadwal Shift</h2>
    </x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Jadwal Shift Karyawan</h1>
            <p class="page-subtitle">{{ $weekStart->translatedFormat('d M') }} — {{ $weekEnd->translatedFormat('d M Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('schedules.index', ['week' => $weekOffset - 1]) }}" class="btn btn-secondary">← Sebelumnya</a>
            <a href="{{ route('schedules.index', ['week' => 0]) }}" class="btn btn-primary">Minggu Ini</a>
            <a href="{{ route('schedules.index', ['week' => $weekOffset + 1]) }}" class="btn btn-secondary">Berikutnya →</a>
        </div>
    </div>

    {{-- Bulk Assignment (Admin Only) --}}
    @if(auth()->user()->isAdmin())
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 mb-6" x-data="{ showBulk: false }">
        <button @click="showBulk = !showBulk" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Atur Jadwal Massal
        </button>

        <div x-show="showBulk" x-transition class="mt-4 p-4 bg-gray-50 rounded-xl" style="display: none;">
            <form method="POST" action="{{ route('admin.schedules.bulk-store') }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="form-label">Shift</label>
                        <select name="shift_id" class="form-select" required>
                            @foreach($shifts as $shift)
                                <option value="{{ $shift->id }}">{{ $shift->name }} ({{ $shift->time_range }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-input" value="{{ $weekStart->format('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="form-input" value="{{ $weekEnd->format('Y-m-d') }}" required>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn btn-success w-full">Terapkan</button>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="form-label">Pilih Karyawan</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 max-h-48 overflow-y-auto">
                        @foreach($employees as $emp)
                            <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-white cursor-pointer">
                                <input type="checkbox" name="user_ids[]" value="{{ $emp->id }}" class="rounded border-gray-300 text-blue-600">
                                <span class="text-sm">{{ $emp->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- Schedule Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table w-full">
                <thead>
                    <tr>
                        <th class="sticky left-0 bg-slate-50 border-r border-slate-200 z-10 min-w-[200px] text-left px-4 py-3">Karyawan</th>
                        @foreach($dates as $date)
                            <th class="text-center min-w-[120px] px-2 py-3 border-b {{ $date->isToday() ? 'bg-blue-100 border-x-2 border-t-2 border-blue-400 relative z-20' : 'bg-slate-50 border-slate-200' }}">
                                <div class="text-[10px] uppercase font-bold tracking-wider mt-1 {{ $date->isToday() ? 'text-blue-600' : 'text-slate-400' }}">{{ $date->translatedFormat('D') }}</div>
                                <div class="text-sm mt-0.5 {{ $date->isToday() ? 'text-blue-800 font-extrabold' : 'text-slate-600' }}">{{ $date->format('d/m') }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($employees as $emp)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="sticky left-0 bg-white border-r border-slate-200 z-10 px-4 py-3 group-hover:bg-slate-50/50">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center text-slate-600 text-xs font-bold border border-slate-200">
                                        {{ substr($emp->name, 0, 1) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $emp->name }}</p>
                                        <p class="text-[10px] text-slate-500 font-medium">{{ $emp->department?->code }}</p>
                                    </div>
                                </div>
                            </td>
                            @foreach($dates as $date)
                                @php
                                    $dateStr = $date->format('Y-m-d');
                                    $assignment = isset($assignments[$emp->id][$dateStr]) ? $assignments[$emp->id][$dateStr]->first() : null;
                                @endphp
                                <td class="text-center px-2 py-3 border-l {{ $date->isToday() ? 'bg-blue-50/80 border-x-2 border-blue-400 relative z-10' : 'border-slate-100' }}" x-data="{ editing: false }">
                                    @if($assignment)
                                        <div class="inline-flex items-center gap-1.5 bg-white border border-slate-200 py-1.5 px-2.5 rounded-md shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $assignment->shift->color }}"></span>
                                            <span class="text-[11px] font-bold text-slate-700">
                                                {{ $assignment->shift->code }}
                                            </span>
                                            @if(auth()->user()->isAdmin() && !$assignment->attendance && $date->gte(now()->startOfDay()))
                                                <form method="POST" action="{{ route('admin.schedules.destroy', $assignment) }}" class="inline ml-1 border-l border-slate-200 pl-1.5 flex items-center">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-slate-300 hover:text-rose-500 transition-colors" title="Hapus">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @elseif(auth()->user()->isAdmin())
                                        <div x-show="!editing" @click="editing = true" class="cursor-pointer p-1.5 rounded-md hover:bg-slate-100 transition-colors group inline-block">
                                            <svg class="w-4 h-4 text-slate-300 group-hover:text-slate-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                        </div>
                                        <div x-show="editing" x-transition @click.away="editing = false" style="display: none;" class="inline-block">
                                            <form method="POST" action="{{ route('admin.schedules.store') }}">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $emp->id }}">
                                                <input type="hidden" name="date" value="{{ $dateStr }}">
                                                <select name="shift_id" class="form-select text-[10px] py-1 px-2 border-slate-300 rounded-md shadow-sm" onchange="this.form.submit()">
                                                    <option value="">Pilih</option>
                                                    @foreach($shifts as $shift)
                                                        <option value="{{ $shift->id }}">{{ $shift->code }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </div>
                                    @else
                                        <div class="text-slate-300 text-xs">-</div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Legend --}}
    <div class="mt-5 flex items-center gap-x-6 gap-y-3 flex-wrap px-2">
        @foreach($shifts as $shift)
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full shadow-sm" style="background-color: {{ $shift->color }}"></span>
                <span class="text-xs font-medium text-slate-600">{{ $shift->name }} <span class="text-slate-400">({{ Carbon\Carbon::parse($shift->start_time)->format('H:i') }} - {{ Carbon\Carbon::parse($shift->end_time)->format('H:i') }})</span></span>
            </div>
        @endforeach
    </div>
</x-app-layout>
