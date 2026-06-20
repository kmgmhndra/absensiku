<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Ajukan Cuti/Izin</h2></x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="page-header">
            <h1 class="page-title">Formulir Pengajuan</h1>
            <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>

        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-8">
            <form method="POST" action="{{ route('leave-requests.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="form-label">Jenis Pengajuan *</label>
                        <select name="type" class="form-select" required>
                            <option value="">Pilih jenis</option>
                            <option value="cuti" {{ old('type') === 'cuti' ? 'selected' : '' }}>Cuti</option>
                            <option value="sakit" {{ old('type') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="izin" {{ old('type') === 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="dinas_luar" {{ old('type') === 'dinas_luar' ? 'selected' : '' }}>Dinas Luar</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Tanggal Mulai *</label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" class="form-input" required>
                            @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Tanggal Selesai *</label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}" class="form-input" required>
                            @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Alasan *</label>
                        <textarea name="reason" class="form-input" rows="4" placeholder="Jelaskan alasan pengajuan..." required>{{ old('reason') }}</textarea>
                        @error('reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Lampiran (opsional)</label>
                        <input type="file" name="attachment" class="form-input" accept=".pdf,.jpg,.jpeg,.png">
                        <p class="text-xs text-gray-400 mt-1">Format: PDF, JPG, PNG. Maks 2MB</p>
                        @error('attachment') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
