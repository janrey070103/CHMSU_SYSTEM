<?php

namespace App\Policies;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ServiceRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Everyone can see some list, controller scopes logic
    }

    public function view(User $user, ServiceRequest $serviceRequest): bool
    {
        if ($user->isAdmin() || $user->isOJT())
            return true;
        return $user->id === $serviceRequest->requester_id;
    }

    public function create(User $user): bool
    {
        return $user->isRequester() || $user->isAdmin();
    }

    public function update(User $user, ServiceRequest $serviceRequest): bool
    {
        if ($user->isAdmin())
            return true;
        // Requesters can edit if it's draft or needs clarification
        if ($user->id === $serviceRequest->requester_id) {
            return in_array($serviceRequest->status, ['Draft', 'Needs Clarification']);
        }
        return false;
    }

    public function delete(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->isAdmin();
    }

    // Custom
    public function approve(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->isAdmin();
    }

    public function close(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->isAdmin();
    }

    public function confirm(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->id === $serviceRequest->requester_id;
    }
}
