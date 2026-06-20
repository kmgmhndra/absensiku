<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'shift_assignment_id',
        'clock_in',
        'clock_out',
        'date',
        'clock_in_status',
        'clock_out_status',
        'late_minutes',
        'early_leave_minutes',
        'overtime_minutes',
        'working_hours',
        'clock_in_notes',
        'clock_out_notes',
        'clock_in_ip',
        'clock_out_ip',
        'clock_in_latitude',
        'clock_in_longitude',
        'clock_out_latitude',
        'clock_out_longitude',
        'clock_in_distance',
        'clock_out_distance',
        'clock_in_device',
        'clock_out_device',
    ];

    protected function casts(): array
    {
        return [
            'clock_in' => 'datetime',
            'clock_out' => 'datetime',
            'date' => 'date',
            'working_hours' => 'decimal:2',
            'clock_in_latitude' => 'decimal:8',
            'clock_in_longitude' => 'decimal:8',
            'clock_out_latitude' => 'decimal:8',
            'clock_out_longitude' => 'decimal:8',
            'clock_in_distance' => 'decimal:2',
            'clock_out_distance' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shiftAssignment(): BelongsTo
    {
        return $this->belongsTo(ShiftAssignment::class);
    }

    /**
     * Check if user has clocked out
     */
    public function getHasClockedOutAttribute(): bool
    {
        return !is_null($this->clock_out);
    }

    /**
     * Get formatted working hours like "7j 30m"
     */
    public function getFormattedWorkingHoursAttribute(): string
    {
        $hours = floor($this->working_hours);
        $minutes = round(($this->working_hours - $hours) * 60);
        return "{$hours}j {$minutes}m";
    }

    /**
     * Scope for specific date
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Scope for date range
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope for late arrivals
     */
    public function scopeLate($query)
    {
        return $query->whereIn('clock_in_status', ['late', 'very_late']);
    }

    /**
     * Calculate distance between two coordinates using Haversine formula
     */
    public static function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000; // meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
