<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = $user->leaveRequests()->with('approver');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaveRequests = $query->orderByDesc('created_at')->paginate(15);

        return view('leave-requests.index', compact('leaveRequests'));
    }

    public function create()
    {
        return view('leave-requests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:cuti,sakit,izin,dinas_luar',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $totalDays = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date'])) + 1;

        $leaveData = [
            'user_id' => $request->user()->id,
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ];

        if ($request->hasFile('attachment')) {
            $leaveData['attachment'] = $request->file('attachment')->store('leave-attachments', 'public');
        }

        LeaveRequest::create($leaveData);

        return redirect()->route('leave-requests.index')
            ->with('success', 'Pengajuan berhasil dikirim dan menunggu persetujuan.');
    }

    public function show(LeaveRequest $leaveRequest)
    {
        $this->authorizeView($leaveRequest);
        $leaveRequest->load(['user.department', 'approver']);
        return view('leave-requests.show', compact('leaveRequest'));
    }

    /**
     * Manage leave requests (admin/manager)
     */
    public function manage(Request $request)
    {
        $user = $request->user();
        $query = LeaveRequest::with(['user.department', 'approver']);

        if ($user->isManager()) {
            $query->whereHas('user', fn($q) => $q->where('department_id', $user->department_id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'pending');
        }

        $leaveRequests = $query->orderByDesc('created_at')->paginate(15);

        return view('leave-requests.manage', compact('leaveRequests'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest)
    {
        if (!$leaveRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        // Mark shift assignments as 'leave' for the leave period
        \App\Models\ShiftAssignment::where('user_id', $leaveRequest->user_id)
            ->whereBetween('date', [$leaveRequest->start_date, $leaveRequest->end_date])
            ->update(['status' => 'leave']);

        return back()->with('success', 'Pengajuan berhasil disetujui.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        $request->validate(['reject_reason' => 'required|string|max:500']);

        if (!$leaveRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $leaveRequest->update([
            'status' => 'rejected',
            'approved_by' => $request->user()->id,
            'reject_reason' => $request->reject_reason,
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    private function authorizeView(LeaveRequest $leaveRequest)
    {
        $user = auth()->user();
        if ($user->isEmployee() && $leaveRequest->user_id !== $user->id) {
            abort(403);
        }
        if ($user->isManager() && $leaveRequest->user->department_id !== $user->department_id) {
            abort(403);
        }
    }
}
