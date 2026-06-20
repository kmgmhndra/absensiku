<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$u = App\Models\User::where('role', 'employee')->first();
$ms = Carbon\Carbon::now()->startOfMonth();
$me = $ms->copy()->endOfMonth();
$count = $u->shiftAssignments()->whereBetween('date', [$ms, $me])->count();
echo "COUNT: " . $count . "\n";
$first = $u->shiftAssignments()->first();
echo "FIRST DATE: " . $first->date . "\n";
