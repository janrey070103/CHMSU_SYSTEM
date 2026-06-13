<?php
use App\Models\Task;
$tasks = Task::whereNull('due_datetime')->whereNotNull('service_request_id')->get();
$count = 0;
foreach($tasks as $t) {
    if ($t->serviceRequest && $t->serviceRequest->preferred_datetime) {
        $t->update(['due_datetime' => $t->serviceRequest->preferred_datetime]);
        $count++;
    }
}
echo "Recovered and set deadlines for {$count} tasks.\n";
