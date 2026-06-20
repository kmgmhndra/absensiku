<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Karyawan</h2></x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Karyawan</h1>
            <p class="page-subtitle">{{ $employees->total() }} karyawan terdaftar</p>
        </div>
        <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Karyawan
        </a>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-4">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, ID, atau email..." class="form-input">
            </div>
            <div>
                <select name="department_id" class="form-select">
                    <option value="">Semua Departemen</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1">Cari</button>
                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>ID</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-gradient-to-br from-blue-400 to-violet-500 rounded-xl flex items-center justify-center text-white text-sm font-bold">
                                        {{ substr($emp->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $emp->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $emp->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td><span class="font-mono text-sm text-gray-600">{{ $emp->employee_id ?? '-' }}</span></td>
                            <td>{{ $emp->department?->name ?? '-' }}</td>
                            <td>{{ $emp->position?->name ?? '-' }}</td>
                            <td><span class="badge bg-blue-100 text-blue-700 capitalize">{{ $emp->role }}</span></td>
                            <td><span class="badge {{ $emp->status_badge }}">{{ ucfirst($emp->status) }}</span></td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.employees.show', $emp) }}" class="btn btn-ghost p-2" title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.employees.edit', $emp) }}" class="btn btn-ghost p-2" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-12 text-gray-400">Tidak ada data karyawan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($employees->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">{{ $employees->links() }}</div>
        @endif
    </div>
</x-app-layout>
