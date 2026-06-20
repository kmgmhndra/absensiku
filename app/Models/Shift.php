<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $fillable = [
        'name',
        'code',
        'start_time',
        'end_time',
        'is_overnight',
        'break_duration_minutes',
        'grace_period_minutes',
        'color',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_overnight' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ShiftAssignment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get formatted time range like "07:00 - 14:00"
     */
    public function getTimeRangeAttribute(): string
    {
        return substr($this->start_time, 0, 5) . ' - ' . substr($this->end_time, 0, 5);
    }

    /**
     * Calculate total working hours for this shift
     */
    public function getWorkingHoursAttribute(): float
    {
        $start = \Carbon\Carbon::createFromTimeString($this->start_time);
        $end = \Carbon\Carbon::createFromTimeString($this->end_time);

        if ($this->is_overnight) {
            $end->addDay();
        }

        $totalMinutes = $start->diffInMinutes($end) - $this->break_duration_minutes;
        return round($totalMinutes / 60, 2);
    }
}
