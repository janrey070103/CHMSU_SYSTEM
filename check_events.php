<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$controller = app(\App\Http\Controllers\Calendar\EventController::class);
// Actually, let's just copy the logic from index():
$calendarEvents = \App\Models\CalendarEvent::with('serviceRequest', 'task')->get()->map(function ($ev) {
    return [
        'id' => $ev->id,
        'title' => $ev->title,
        'start' => $ev->start_time->format('Y-m-d H:i:s'),
        'end' => $ev->end_time ? $ev->end_time->format('Y-m-d H:i:s') : $ev->start_time->format('Y-m-d H:i:s'),
        'status' => $ev->status,
        'type' => $ev->task_id ? 'task' : 'event',
    ];
});

$linkedTaskIds = \App\Models\CalendarEvent::whereNotNull('task_id')->pluck('task_id')->toArray();
$standaloneTasks = \App\Models\Task::whereNotNull('due_datetime')
    ->whereNotIn('id', $linkedTaskIds)
    ->whereNotIn('status', ['Completed', 'Cancelled'])
    ->get()
    ->map(function ($task) {
        return [
            'id' => 'task-' . $task->id,
            'title' => $task->title,
            'start' => $task->due_datetime->format('Y-m-d H:i:s'),
            'end' => $task->due_datetime->format('Y-m-d H:i:s'),
            'type' => 'task',
        ];
    });

$events = $calendarEvents->concat($standaloneTasks)->values();

$countMarch27 = 0;
foreach ($events as $e) {
    if (strpos($e['start'], '2026-03-27') !== false || strpos($e['end'], '2026-03-27') !== false || ($e['start'] <= '2026-03-27' && $e['end'] >= '2026-03-27 23:59:59')) {
        echo "{$e['title']} ({$e['type']}) | Start: {$e['start']} | End: {$e['end']}\n";
        $countMarch27++;
    }
}
echo "Total on March 27: $countMarch27\n";
