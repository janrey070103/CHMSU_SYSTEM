<?php

namespace App\Http\Controllers\Tasks;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AssignmentController extends Controller
{
    public function assign(Request $request, Task $task, TaskService $service)
    {
        // Only admins can assign tasks
        Gate::authorize('create', Task::class);

        $validated = $request->validate([
            'assignee_ids' => 'nullable|array',
            'assignee_ids.*' => 'exists:users,id',
        ]);

        $ids = $request->input('assignee_ids', []);
        $service->assignTask($task, $ids);

        $count = count($ids);
        $message = $count > 0
            ? "Task assigned to {$count} member(s) successfully."
            : "All assignees removed from this task.";

        return back()->with('success', $message);
    }
}
