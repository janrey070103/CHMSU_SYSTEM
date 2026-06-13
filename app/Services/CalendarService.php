<?php

namespace App\Services;

use App\Models\CalendarEvent;
use Carbon\Carbon;

class CalendarService
{
    public function scheduleEvent(array $data)
    {
        // Simple conflict detection logic could go here
        $start = Carbon::parse($data['start_time']);
        $end = Carbon::parse($data['end_time']);

        $conflict = CalendarEvent::where(function ($q) use ($start, $end) {
            $q->whereBetween('start_time', [$start, $end])
                ->orWhereBetween('end_time', [$start, $end]);
        })->where('venue', $data['venue'])->exists();

        if ($conflict) {
            throw new \Exception("Scheduling conflict detected at " . $data['venue']);
        }

        return CalendarEvent::create($data);
    }

    public function rescheduleEvent(CalendarEvent $event, array $data)
    {
        $event->update($data);
        return $event;
    }
}

