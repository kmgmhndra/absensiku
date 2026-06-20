<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Pengajuan Cuti/Izin</h2></x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Pengajuan Saya</h1>
        </div>
        <a href="{{ route('leave-requests.create') }}" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Ajukan Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Tipe</th><th>Tanggal</th><th>Durasi</th><th>Alasan</th><th>Status</th><th>Diproses Oleh</th></tr></thead>
                <tbody>
                    @forelse($leaveRequests as $lr)
                        <tr>
                            <td><span class="badge bg-blue-100 text-blue-700">{{ $lr->type_labels }}</span></td>
                            <td class="font-medium">{{ $lr->start_date->format('d/m/Y') }} — {{ $lr->end_date->format('d/m/Y') }}</td>
                            <td>{{ $lr->total_days }} hari</td>
                            <td class="max-w-xs truncate">{{ $lr->reason }}</td>
                            <td><span class="badge {{ $lr->status_badge }}">{{ ucfirst($lr->status) }}</span></td>
                            <td>{{ $lr->approver?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-12 text-gray-400">Belum ada pengajuan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leaveRequests->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">{{ $leaveRequests->links() }}</div>
        @endif
    </div>
</x-app-layout>
