<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$u = App\Models\User::where('role', 'employee')->first();
$monthStart = Carbon\Carbon::now()->startOfMonth();
$monthEnd = $monthStart->copy()->endOfMonth();

$schedule = $u->shiftAssignments()
    ->with(['shift', 'attendance'])
    ->whereBetween('date', [$monthStart, $monthEnd])
    ->orderBy('date')
    ->get();

$dates = [];
$daysInMonth = $monthStart->daysInMonth;
for ($i = 0; $i < $daysInMonth; $i++) {
    $dates[] = $monthStart->copy()->addDays($i);
}

foreach($dates as $date) {
    $daySchedule = $schedule->first(function($s) use ($date) {
        return $s->date->format('Y-m-d') === $date->format('Y-m-d');
    });
    if ($daySchedule) {
        echo "MATCH: " . $date->format('Y-m-d') . " with " . $daySchedule->date->format('Y-m-d') . "\n";
    } else {
        echo "NO MATCH: " . $date->format('Y-m-d') . "\n";
    }
}
