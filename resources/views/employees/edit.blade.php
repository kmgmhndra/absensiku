<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Edit Karyawan</h2></x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="page-header">
            <div>
                <h1 class="page-title">Edit Data Karyawan</h1>
                <p class="page-subtitle">{{ $employee->name }} ({{ $employee->employee_id }})</p>
            </div>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>

        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-8">
            <form method="POST" action="{{ route('admin.employees.update', $employee) }}" x-data="employeeForm()">
                @csrf @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="form-input" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">ID Karyawan *</label>
                        <input type="text" name="employee_id" value="{{ old('employee_id', $employee->employee_id) }}" class="form-input" required>
                        @error('employee_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="form-input" required>
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Departemen *</label>
                        <select name="department_id" class="form-select" x-model="departmentId" @change="loadPositions()" required>
                            <option value="">Pilih Departemen</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ $employee->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Jabatan *</label>
                        <select name="position_id" class="form-select" x-model="positionId" required>
                            <template x-for="pos in positions" :key="pos.id">
                                <option :value="pos.id" x-text="pos.name" :selected="pos.id == positionId"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-select" required>
                            <option value="employee" {{ $employee->role === 'employee' ? 'selected' : '' }}>Karyawan</option>
                            <option value="manager" {{ $employee->role === 'manager' ? 'selected' : '' }}>Manager</option>
                            <option value="admin" {{ $employee->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Bergabung *</label>
                        <input type="date" name="join_date" value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ $employee->status === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ $employee->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Password Baru (opsional)</label>
                        <input type="password" name="password" class="form-input" placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <div>
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-input">
                    </div>
                </div>

                <div class="mt-8 flex justify-between">
                    <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" onsubmit="return confirm('Yakin hapus karyawan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Karyawan</button>
                    </form>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function employeeForm() {
            return {
                departmentId: '{{ old("department_id", $employee->department_id) }}',
                positionId: '{{ old("position_id", $employee->position_id) }}',
                positions: [],
                init() { this.loadPositions(); },
                async loadPositions() {
                    if (!this.departmentId) { this.positions = []; return; }
                    const res = await fetch(`/api/positions/${this.departmentId}`);
                    this.positions = await res.json();
                }
            }
        }
    </script>
</x-app-layout>
