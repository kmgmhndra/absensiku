<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_id',
        'department_id',
        'position_id',
        'role',
        'phone',
        'avatar',
        'join_date',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'join_date' => 'date',
        ];
    }

    // ========================
    // Relationships
    // ========================

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function shiftAssignments(): HasMany
    {
        return $this->hasMany(ShiftAssignment::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    // ========================
    // Role Helpers
    // ========================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }

    // ========================
    // Attendance Helpers
    // ========================

    /**
     * Get today's shift assignment
     */
    public function todayShift()
    {
        return $this->shiftAssignments()
            ->with('shift')
            ->whereDate('date', Carbon::today())
            ->first();
    }

    /**
     * Get today's attendance record
     */
    public function todayAttendance()
    {
        return $this->attendances()
            ->whereDate('date', Carbon::today())
            ->first();
    }

    /**
     * Check if user has clocked in today
     */
    public function hasClockedInToday(): bool
    {
        return $this->attendances()
            ->whereDate('date', Carbon::today())
            ->whereNotNull('clock_in')
            ->exists();
    }

    /**
     * Check if user has clocked out today
     */
    public function hasClockedOutToday(): bool
    {
        return $this->attendances()
            ->whereDate('date', Carbon::today())
            ->whereNotNull('clock_out')
            ->exists();
    }

    /**
     * Get this week's schedule
     */
    public function weeklySchedule($weekStart = null)
    {
        $start = $weekStart ? Carbon::parse($weekStart)->startOfWeek() : Carbon::now()->startOfWeek();
        $end = $start->copy()->endOfWeek();

        return $this->shiftAssignments()
            ->with('shift')
            ->whereBetween('date', [$start, $end])
            ->orderBy('date')
            ->get();
    }

    /**
     * Get active status label
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'active' => 'bg-green-100 text-green-800',
            'inactive' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for employees only (not admin)
     */
    public function scopeEmployees($query)
    {
        return $query->whereIn('role', ['employee', 'manager']);
    }
}
