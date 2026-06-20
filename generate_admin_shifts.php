<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Shift;
use App\Models\ShiftAssignment;
use Carbon\Carbon;

$admin = User::where('role', 'admin')->first();
$shifts = Shift::all();
$today = Carbon::today();
$startOfMonth = $today->copy()->startOfMonth();
$daysInMonth = $today->daysInMonth;

// Give admin morning shifts (index 0) mostly, just for demo
for ($i = 0; $i < $daysInMonth; $i++) {
    $date = $startOfMonth->copy()->addDays($i);
    $shiftIndex = $i % 3; // similar to seeder

    ShiftAssignment::updateOrCreate([
        'user_id' => $admin->id,
        'date' => $date->format('Y-m-d')
    ], [
        'shift_id' => $shifts[$shiftIndex]->id,
        'status' => $date->lt($today) ? 'completed' : 'scheduled',
    ]);
}
echo "Admin shifts generated successfully.\n";
