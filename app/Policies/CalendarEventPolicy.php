<?php

namespace App\Policies;

use App\Models\CalendarEvent;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CalendarEventPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Read-only view might be public to all staff, handled by controller
    }

    public function view(User $user, CalendarEvent $calendarEvent): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return (bool) $user->isAdmin();
    }

    public function update(User $user, CalendarEvent $calendarEvent): bool
    {
        return (bool) $user->isAdmin();
    }

    public function delete(User $user, CalendarEvent $calendarEvent): bool
    {
        return (bool) $user->isAdmin();
    }
}
