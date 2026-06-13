<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isOJT(); // Scoped in controller
    }

    public function view(User $user, Task $task): bool
    {
        if ($user->isAdmin())
            return true;
        if ($user->isOJT())
            return true; // OJTs can see all tasks or just assigned, handled in controller/query

        // Requesters can see if they own the related SR
        if ($task->serviceRequest) {
            return $user->id === $task->serviceRequest->requester_id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Task $task): bool
    {
        if ($user->isAdmin())
            return true;

        // OJT can update if assigned (pivot or legacy column)
        if ($user->isOJT()) {
            return $user->id === $task->assignee_id || $task->assignees->contains('id', $user->id);
        }

        return false;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->isAdmin();
    }

    public function escalate(User $user, Task $task): bool
    {
        return $user->isOJT() && ($user->id === $task->assignee_id || $task->assignees->contains('id', $user->id));
    }
}
