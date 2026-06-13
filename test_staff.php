<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$startDate = now()->subDays(60);
$endDate = now();

$staffWorkload = Illuminate\Support\Facades\DB::table('users')
    ->join('task_user', 'users.id', '=', 'task_user.user_id')
    ->join('tasks', 'tasks.id', '=', 'task_user.task_id')
    ->whereBetween('tasks.created_at', [$startDate, $endDate])
    ->selectRaw('users.name, SUM(CASE WHEN tasks.status = \'Completed\' THEN 1 ELSE 0 END) as completed_count, SUM(CASE WHEN tasks.status != \'Completed\' THEN 1 ELSE 0 END) as open_count')
    ->groupBy('users.id', 'users.name')
    ->get();

$staffNames = $staffWorkload->pluck('name')->values()->toArray();
$staffCompleted = $staffWorkload->pluck('completed_count')->map(fn($c) => (int) $c)->values()->toArray();
$staffOpen = $staffWorkload->pluck('open_count')->map(fn($c) => (int) $c)->values()->toArray();

echo json_encode([
    'names' => $staffNames,
    'completed' => $staffCompleted,
    'open' => $staffOpen,
]);
