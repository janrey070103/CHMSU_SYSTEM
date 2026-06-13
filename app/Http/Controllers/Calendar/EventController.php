<?php

namespace App\Http\Controllers\Calendar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CalendarEvent;
use App\Models\Location;
use App\Models\Task;
use App\Models\Unit;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function index()
    {
        // Fetch calendar events
        $calendarEvents = CalendarEvent::with('serviceRequest', 'task')->get()->map(function ($ev) {
            return [
                'id' => $ev->id,
                'title' => $ev->title,
                'start' => $ev->start_time->format('Y-m-d H:i:s'),
                'end' => $ev->end_time ? $ev->end_time->format('Y-m-d H:i:s') : $ev->start_time->format('Y-m-d H:i:s'),
                'venue' => $ev->venue,
                'status' => $ev->status,
                'description' => $ev->description,
                'type' => $ev->task_id ? 'task' : 'event',
            ];
        });

        // Fetch tasks with deadlines that do NOT have a linked calendar event
        $linkedTaskIds = CalendarEvent::whereNotNull('task_id')->pluck('task_id')->toArray();
        $standaloneTasks = Task::whereNotNull('due_datetime')
            ->whereNotIn('id', $linkedTaskIds)
            ->whereNotIn('status', ['Completed', 'Cancelled'])
            ->get()
            ->map(function ($task) {
                return [
                    'id' => 'task-' . $task->id,
                    'title' => $task->title,
                    'start' => $task->due_datetime->format('Y-m-d H:i:s'),
                    'end' => $task->due_datetime->format('Y-m-d H:i:s'),
                    'venue' => null,
                    'status' => $task->status,
                    'description' => $task->description,
                    'type' => 'task',
                ];
            });

        $events = $calendarEvents->concat($standaloneTasks)->values();

        $assignableUsers = User::whereHas('role', function ($q) {
            $q->whereIn('name', ['OJT', 'Admin']);
        })->orderBy('name')->get();

        $units = Unit::orderBy('name')->get();
        $locations = Location::all();

        return view('calendar.index', compact('events', 'assignableUsers', 'units', 'locations'));
    }

    public function store(Request $request, TaskService $taskService)
    {
        Gate::authorize('create', CalendarEvent::class);

        $validated = $request->validate([
            'type' => 'required|in:Event,Task',
            'duration_type' => 'nullable|in:single,multi',
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'nullable|required_if:duration_type,multi|date|after_or_equal:start_time',
            'end_time_time' => 'nullable|required_if:duration_type,single|date_format:H:i',
            'description' => 'nullable|string',
            'venue' => 'nullable|string|max:255',
            'status' => 'nullable|string|in:Scheduled,Ongoing,Completed,Cancelled',
            'priority' => 'nullable|string|in:Urgent,High,Medium,Low',
            'assignee_ids' => 'nullable|array',
            'assignee_ids.*' => 'exists:users,id',
            'unit_id' => 'nullable|exists:units,id',
            'location_id' => 'nullable|exists:locations,id',
        ]);

        if ($validated['type'] === 'Task') {
            $task = Task::create([
                'title' => 'Scheduled Task: ' . $validated['title'],
                'description' => $validated['description'],
                'priority' => $validated['priority'] ?? 'Medium',
                'status' => 'Pending',
                'due_datetime' => $validated['start_time'],
                'unit_id' => $validated['unit_id'] ?? null,
                'location_id' => $validated['location_id'] ?? null,
            ]);

            if (!empty($validated['assignee_ids'])) {
                $taskService->assignTask($task, $validated['assignee_ids']);
            }

            CalendarEvent::create([
                'task_id' => $task->id,
                'title' => $validated['title'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['start_time'],
                'status' => 'Scheduled',
                'color_code' => '#EF4444',
                'description' => $validated['description'],
            ]);

            return back()->with('success', 'Task scheduled onto calendar successfully.');
        } else {
            $status = $validated['status'] ?? 'Scheduled';
            $color = $status === 'Scheduled' ? '#3B82F6' : '#10B981';
            $durationType = $validated['duration_type'] ?? 'single';

            if ($durationType === 'single') {
                // Merge start date with end time
                $startDate = \Carbon\Carbon::parse($validated['start_time'])->format('Y-m-d');
                $endTime = \Carbon\Carbon::parse($startDate . ' ' . $validated['end_time_time'] . ':00');

                // Safety check: end time must be at or after start time
                if ($endTime->lt(\Carbon\Carbon::parse($validated['start_time']))) {
                    return back()->withErrors(['end_time_time' => 'End time must be after start time on a 1-day event.'])->withInput();
                }
            } else {
                $endTime = \Carbon\Carbon::parse($validated['end_time']);
            }

            CalendarEvent::create([
                'title' => $validated['title'],
                'start_time' => $validated['start_time'],
                'end_time' => $endTime,
                'venue' => $validated['venue'],
                'status' => $status,
                'color_code' => $color,
                'description' => $validated['description'],
            ]);

            return back()->with('success', 'Event added to calendar successfully.');
        }
    }

    public function destroy($id)
    {
        $event = CalendarEvent::findOrFail($id);
        Gate::authorize('delete', $event);

        $event->delete();

        return back()->with('success', 'Event deleted from calendar.');
    }

    public function partial(CalendarEvent $calendar)
    {
        Gate::authorize('view', $calendar);
        // Load relationships if necessary in the future
        return view('calendar.partial', compact('calendar'));
    }
}
