<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Jabatan</h2></x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Jabatan</h1>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Add Form --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 h-fit">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Jabatan</h3>
            <form method="POST" action="{{ route('admin.positions.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Departemen *</label>
                        <select name="department_id" class="form-select" required>
                            <option value="">Pilih Departemen</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Nama Jabatan *</label>
                        <input type="text" name="name" class="form-input" placeholder="Nama jabatan" required>
                    </div>
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-input" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Tambah</button>
                </div>
            </form>
        </div>

        {{-- Position List grouped by department --}}
        <div class="lg:col-span-2 space-y-6">
            @foreach($departments as $dept)
                @php $deptPositions = $positions[$dept->id] ?? collect(); @endphp
                @if($deptPositions->count() > 0)
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
                            <h4 class="font-bold text-gray-900">{{ $dept->name }} <span class="text-gray-400 font-normal">({{ $dept->code }})</span></h4>
                        </div>
                        <div class="divide-y divide-gray-50">
                            @foreach($deptPositions as $pos)
                                <div class="flex items-center justify-between px-6 py-3 hover:bg-gray-50 transition-colors">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $pos->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $pos->users_count }} karyawan</p>
                                    </div>
                                    @if($pos->users_count === 0)
                                        <form method="POST" action="{{ route('admin.positions.destroy', $pos) }}" onsubmit="return confirm('Hapus jabatan ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-gray-300 hover:text-red-500 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</x-app-layout>
