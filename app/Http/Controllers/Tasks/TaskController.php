<?php

namespace App\Http\Controllers\Tasks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Task::with('serviceRequest', 'assignee', 'assignees')->orderBy('created_at', 'desc');

        // RBAC logic for viewing tasks
        if ($user->isOJT()) {
            $query->where(function ($q) use ($user) {
                $q->whereNull('assignee_id')
                    ->orWhere('assignee_id', $user->id)
                    ->orWhereHas('assignees', function ($q2) use ($user) {
                        $q2->where('users.id', $user->id);
                    });
            });
        } elseif ($user->isRequester()) {
            $query->whereHas('serviceRequest', function ($q) use ($user) {
                $q->where('requester_id', $user->id);
            });
        }

        $tasks = $query->paginate(15);

        // Assignable users: OJTs + Admins (for multi-assignment)
        $assignableUsers = User::whereHas('role', function ($q) {
            $q->whereIn('name', ['OJT', 'Admin']);
        })->orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'assignableUsers'));
    }

    public function partial(Task $task)
    {
        Gate::authorize('view', $task);
        $task->load('serviceRequest.requester', 'serviceRequest.unit', 'serviceRequest.location', 'assignee', 'assignees');
        return view('tasks.partial', compact('task'));
    }

    public function updateProgress(Request $request, Task $task, \App\Services\TaskService $service)
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'status' => 'required|string|in:Pending,In Progress,Blocked/Needs Admin,Completed,Cancelled',
            'notes' => 'nullable|string'
        ]);

        $service->updateProgress($task, $validated['status'], $validated['notes'] ?? null);

        return back()->with('success', 'Task progress updated.');
    }

    public function escalate(Request $request, Task $task, \App\Services\TaskService $service)
    {
        Gate::authorize('escalate', $task);

        $validated = $request->validate([
            'reason' => 'required|string'
        ]);

        $service->escalate($task, $validated['reason']);

        return back()->with('success', 'Task escalated to Admin.');
    }
}
