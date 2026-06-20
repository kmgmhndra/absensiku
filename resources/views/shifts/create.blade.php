<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">{{ isset($shift) ? 'Edit' : 'Tambah' }} Shift</h2></x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="page-header">
            <h1 class="page-title">{{ isset($shift) ? 'Edit' : 'Tambah' }} Shift</h1>
            <a href="{{ route('admin.shifts.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>

        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-8">
            <form method="POST" action="{{ isset($shift) ? route('admin.shifts.update', $shift) : route('admin.shifts.store') }}">
                @csrf
                @if(isset($shift)) @method('PUT') @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Nama Shift *</label>
                        <input type="text" name="name" value="{{ old('name', $shift->name ?? '') }}" class="form-input" placeholder="Shift Pagi" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Kode Shift *</label>
                        <input type="text" name="code" value="{{ old('code', $shift->code ?? '') }}" class="form-input" placeholder="PAGI" required>
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Jam Mulai *</label>
                        <input type="time" name="start_time" value="{{ old('start_time', isset($shift) ? substr($shift->start_time, 0, 5) : '') }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Jam Selesai *</label>
                        <input type="time" name="end_time" value="{{ old('end_time', isset($shift) ? substr($shift->end_time, 0, 5) : '') }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Durasi Istirahat (menit) *</label>
                        <input type="number" name="break_duration_minutes" value="{{ old('break_duration_minutes', $shift->break_duration_minutes ?? 60) }}" class="form-input" min="0" required>
                    </div>
                    <div>
                        <label class="form-label">Toleransi Keterlambatan (menit) *</label>
                        <input type="number" name="grace_period_minutes" value="{{ old('grace_period_minutes', $shift->grace_period_minutes ?? 15) }}" class="form-input" min="0" required>
                    </div>
                    <div>
                        <label class="form-label">Warna</label>
                        <input type="color" name="color" value="{{ old('color', $shift->color ?? '#3B82F6') }}" class="h-12 w-full rounded-xl border-gray-300 cursor-pointer">
                    </div>
                    <div class="flex items-center gap-6 pt-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_overnight" value="1" {{ old('is_overnight', $shift->is_overnight ?? false) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600">
                            <span class="text-sm font-medium text-gray-700">Shift Malam (Overnight)</span>
                        </label>
                        @if(isset($shift))
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $shift->is_active) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600">
                                <span class="text-sm font-medium text-gray-700">Aktif</span>
                            </label>
                        @endif
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a href="{{ route('admin.shifts.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">{{ isset($shift) ? 'Simpan Perubahan' : 'Tambah Shift' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
