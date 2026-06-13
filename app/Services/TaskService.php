<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;

class TaskService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Assign one or more users to a task.
     * Only notifies newly-added assignees (not existing ones).
     */
    public function assignTask(Task $task, $assigneeIds)
    {
        $ids = is_array($assigneeIds) ? $assigneeIds : [$assigneeIds];
        $ids = array_filter($ids); // remove any empty/null values

        // Get current assignee IDs BEFORE syncing so we can diff
        $currentIds = $task->assignees()->pluck('users.id')->toArray();
        $newlyAdded = array_diff($ids, $currentIds);

        // Sync the pivot table (this replaces all current assignments)
        $task->assignees()->sync($ids);

        // Set primary assignee for backward compatibility
        $task->update([
            'assignee_id' => !empty($ids) ? $ids[0] : null,
        ]);

        // Only notify NEWLY added users (skip users who were already assigned)
        if (!empty($newlyAdded)) {
            $addedUsers = User::whereIn('id', $newlyAdded)->get();
            foreach ($addedUsers as $user) {
                $this->notificationService->sendNotification(
                    $user->id,
                    'task_assigned',
                    "You have been assigned to task: \"{$task->title}\".",
                    route('tasks.index')
                );
            }
        }

        return $task;
    }

    public function updateProgress(Task $task, $status, $notes = null)
    {
        $data = ['status' => $status];
        if ($notes) {
            $data['notes'] = $notes;
        }
        $task->update($data);

        // If completed, notify the requester
        if ($status === 'Completed' && $task->serviceRequest) {
            $task->serviceRequest->update(['status' => 'Closed']);

            if ($task->serviceRequest->requester_id) {
                $this->notificationService->sendNotification(
                    $task->serviceRequest->requester_id,
                    'task_completed',
                    "Your request {$task->serviceRequest->reference_code} has been completed.",
                    route('requests.index')
                );
            }
        }

        // If blocked, notify admins
        if ($status === 'Blocked/Needs Admin') {
            $admins = User::whereHas('role', fn($q) => $q->where('name', 'Admin'))->get();
            foreach ($admins as $admin) {
                $this->notificationService->sendNotification(
                    $admin->id,
                    'task_blocked',
                    "Task \"{$task->title}\" is blocked and needs admin attention.",
                    route('tasks.index')
                );
            }
        }

        // Notify requester of general progress updates
        if (in_array($status, ['Pending', 'In Progress']) && $task->serviceRequest) {
            if ($task->serviceRequest->requester_id) {
                $this->notificationService->sendNotification(
                    $task->serviceRequest->requester_id,
                    'task_updated',
                    "Task \"{$task->title}\" has been updated to: {$status}.",
                    route('requests.index')
                );
            }
        }

        return $task;
    }

    public function escalate(Task $task, $reason = null)
    {
        $task->update([
            'status' => 'Blocked/Needs Admin',
            'notes' => $reason ? $task->notes . "\n[Escalation Reason]: " . $reason : $task->notes
        ]);

        // Notify admins about escalation
        $admins = User::whereHas('role', fn($q) => $q->where('name', 'Admin'))->get();
        foreach ($admins as $admin) {
            $this->notificationService->sendNotification(
                $admin->id,
                'task_escalated',
                "Task \"{$task->title}\" has been escalated: " . ($reason ?? 'No reason given.'),
                route('tasks.index')
            );
        }

        return $task;
    }
}
