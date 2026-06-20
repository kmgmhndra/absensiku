<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Departemen</h2></x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Departemen</h1>
            <p class="page-subtitle">{{ $departments->count() }} departemen terdaftar</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Add Form --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 h-fit">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Departemen</h3>
            <form method="POST" action="{{ route('admin.departments.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Nama *</label>
                        <input type="text" name="name" class="form-input" placeholder="Nama departemen" required>
                    </div>
                    <div>
                        <label class="form-label">Kode *</label>
                        <input type="text" name="code" class="form-input" placeholder="IGD, ADM, dll" required>
                    </div>
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-input" rows="2" placeholder="Deskripsi singkat"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Tambah</button>
                </div>
            </form>
        </div>

        {{-- Department List --}}
        <div class="lg:col-span-2">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($departments as $dept)
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-5 hover:shadow-lg transition-all" x-data="{ editing: false }">
                        <div x-show="!editing">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $dept->name }}</h4>
                                    <span class="font-mono text-xs text-gray-400">{{ $dept->code }}</span>
                                </div>
                                <span class="badge {{ $dept->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $dept->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 mb-3">{{ $dept->description ?? '-' }}</p>
                            <div class="flex items-center justify-between">
                                <div class="flex gap-3 text-xs text-gray-400">
                                    <span>{{ $dept->users_count }} karyawan</span>
                                    <span>{{ $dept->positions_count }} jabatan</span>
                                </div>
                                <div class="flex gap-1">
                                    <button @click="editing = true" class="btn btn-ghost p-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    @if($dept->users_count === 0)
                                        <form method="POST" action="{{ route('admin.departments.destroy', $dept) }}" onsubmit="return confirm('Hapus?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-ghost p-1.5 text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                        {{-- Edit Form --}}
                        <div x-show="editing" style="display:none">
                            <form method="POST" action="{{ route('admin.departments.update', $dept) }}">
                                @csrf @method('PUT')
                                <div class="space-y-3">
                                    <input type="text" name="name" value="{{ $dept->name }}" class="form-input text-sm" required>
                                    <input type="text" name="code" value="{{ $dept->code }}" class="form-input text-sm" required>
                                    <textarea name="description" class="form-input text-sm" rows="2">{{ $dept->description }}</textarea>
                                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" {{ $dept->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600"><span class="text-sm">Aktif</span></label>
                                    <div class="flex gap-2">
                                        <button type="submit" class="btn btn-primary btn-sm flex-1 text-xs py-2">Simpan</button>
                                        <button type="button" @click="editing = false" class="btn btn-secondary btn-sm text-xs py-2">Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
