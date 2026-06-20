<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-bold text-gray-900">Detail Pengajuan</h2></x-slot>

    <div class="max-w-2xl mx-auto">
        <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary mb-6">← Kembali</a>

        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">{{ $leaveRequest->type_labels }}</h3>
                <span class="badge {{ $leaveRequest->status_badge }} text-base px-4 py-2">{{ ucfirst($leaveRequest->status) }}</span>
            </div>

            <dl class="space-y-4">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-gray-500">Karyawan</dt>
                    <dd class="font-medium">{{ $leaveRequest->user->name }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-gray-500">Departemen</dt>
                    <dd>{{ $leaveRequest->user->department?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-gray-500">Tanggal</dt>
                    <dd class="font-medium">{{ $leaveRequest->start_date->format('d/m/Y') }} — {{ $leaveRequest->end_date->format('d/m/Y') }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-gray-500">Durasi</dt>
                    <dd>{{ $leaveRequest->total_days }} hari</dd>
                </div>
                <div class="py-2 border-b border-gray-100">
                    <dt class="text-gray-500 mb-1">Alasan</dt>
                    <dd>{{ $leaveRequest->reason }}</dd>
                </div>
                @if($leaveRequest->approver)
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <dt class="text-gray-500">Diproses oleh</dt>
                        <dd>{{ $leaveRequest->approver->name }} ({{ $leaveRequest->approved_at?->format('d/m/Y H:i') }})</dd>
                    </div>
                @endif
                @if($leaveRequest->reject_reason)
                    <div class="py-2">
                        <dt class="text-gray-500 mb-1">Alasan Ditolak</dt>
                        <dd class="text-red-600">{{ $leaveRequest->reject_reason }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>
</x-app-layout>
