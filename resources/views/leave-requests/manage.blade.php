<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Kelola Cuti/Izin</h2></x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Kelola Pengajuan Cuti/Izin</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.leave-requests.manage', ['status' => 'pending']) }}" class="btn {{ request('status', 'pending') === 'pending' ? 'btn-primary' : 'btn-secondary' }}">Pending</a>
            <a href="{{ route('admin.leave-requests.manage', ['status' => 'approved']) }}" class="btn {{ request('status') === 'approved' ? 'btn-success' : 'btn-secondary' }}">Disetujui</a>
            <a href="{{ route('admin.leave-requests.manage', ['status' => 'rejected']) }}" class="btn {{ request('status') === 'rejected' ? 'btn-danger' : 'btn-secondary' }}">Ditolak</a>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($leaveRequests as $lr)
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all">
                <div class="flex items-start justify-between">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-violet-500 rounded-xl flex items-center justify-center text-white font-bold">
                            {{ substr($lr->user->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">{{ $lr->user->name }}</h4>
                            <p class="text-sm text-gray-500">{{ $lr->user->department?->name }} • {{ $lr->user->employee_id }}</p>
                            <div class="mt-2 flex items-center gap-3 flex-wrap">
                                <span class="badge bg-blue-100 text-blue-700">{{ $lr->type_labels }}</span>
                                <span class="text-sm text-gray-600">{{ $lr->start_date->format('d/m/Y') }} — {{ $lr->end_date->format('d/m/Y') }}</span>
                                <span class="text-sm font-semibold text-gray-700">{{ $lr->total_days }} hari</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">{{ $lr->reason }}</p>
                            @if($lr->attachment)
                                <a href="{{ Storage::url($lr->attachment) }}" target="_blank" class="text-sm text-blue-600 hover:underline mt-1 inline-block">📎 Lihat Lampiran</a>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge {{ $lr->status_badge }}">{{ ucfirst($lr->status) }}</span>
                    </div>
                </div>

                @if($lr->isPending())
                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-3">
                        <form method="POST" action="{{ route('admin.leave-requests.approve', $lr) }}" class="flex-shrink-0">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Setujui
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.leave-requests.reject', $lr) }}" class="flex-1 flex items-center gap-2" x-data="{ show: false }">
                            @csrf
                            <button type="button" @click="show = !show" class="btn btn-danger flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Tolak
                            </button>
                            <div x-show="show" x-transition class="flex-1 flex gap-2" style="display:none">
                                <input type="text" name="reject_reason" class="form-input flex-1" placeholder="Alasan penolakan..." required>
                                <button type="submit" class="btn btn-danger">Kirim</button>
                            </div>
                        </form>
                    </div>
                @endif

                @if($lr->status === 'rejected' && $lr->reject_reason)
                    <div class="mt-3 p-3 bg-red-50 rounded-xl">
                        <p class="text-sm text-red-700"><strong>Alasan Ditolak:</strong> {{ $lr->reject_reason }}</p>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-12 text-center text-gray-400">
                <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-lg">Tidak ada pengajuan {{ request('status', 'pending') }}</p>
            </div>
        @endforelse

        @if($leaveRequests->hasPages())
            <div class="mt-4">{{ $leaveRequests->links() }}</div>
        @endif
    </div>
</x-app-layout>
