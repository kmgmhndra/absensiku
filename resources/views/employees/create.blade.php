<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Tambah Karyawan</h2></x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="page-header">
            <div>
                <h1 class="page-title">Tambah Karyawan Baru</h1>
                <p class="page-subtitle">Isi data karyawan lengkap</p>
            </div>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>

        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-8">
            <form method="POST" action="{{ route('admin.employees.store') }}" x-data="employeeForm()">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">ID Karyawan *</label>
                        <input type="text" name="employee_id" value="{{ old('employee_id') }}" class="form-input" placeholder="EMP-XXX" required>
                        @error('employee_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-input" required>
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Departemen *</label>
                        <select name="department_id" class="form-select" x-model="departmentId" @change="loadPositions()" required>
                            <option value="">Pilih Departemen</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Jabatan *</label>
                        <select name="position_id" class="form-select" required>
                            <option value="">Pilih departemen dulu</option>
                            <template x-for="pos in positions" :key="pos.id">
                                <option :value="pos.id" x-text="pos.name"></option>
                            </template>
                        </select>
                        @error('position_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-select" required>
                            <option value="employee">Karyawan</option>
                            <option value="manager">Manager</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Bergabung *</label>
                        <input type="date" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-input" required>
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Konfirmasi Password *</label>
                        <input type="password" name="password_confirmation" class="form-input" required>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Karyawan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function employeeForm() {
            return {
                departmentId: '{{ old("department_id") }}',
                positions: [],
                async loadPositions() {
                    if (!this.departmentId) { this.positions = []; return; }
                    const res = await fetch(`/api/positions/${this.departmentId}`);
                    this.positions = await res.json();
                }
            }
        }
    </script>
</x-app-layout>
