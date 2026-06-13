<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ServiceRequest;
use App\Models\Task;
use App\Models\CalendarEvent;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // -------------------------------------------------------------
        // IF ROLE IS REQUESTER (DEPARTMENT)
        // -------------------------------------------------------------
        if ($user->isRequester()) {
            $myTotalRequests = ServiceRequest::where('requester_id', $user->id)->count();
            $myPendingRequests = ServiceRequest::where('requester_id', $user->id)->whereIn('status', ['Submitted', 'Needs Clarification', 'Rejected', 'Reopened'])->count();
            $myProcessingRequests = ServiceRequest::where('requester_id', $user->id)->whereIn('status', ['Approved', 'In Progress'])->count();
            $myCompletedRequests = ServiceRequest::where('requester_id', $user->id)->whereIn('status', ['Closed', 'Completed'])->count();

            $myRecentRequests = ServiceRequest::where('requester_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            return view('dashboard.index', compact(
                'myTotalRequests',
                'myPendingRequests',
                'myProcessingRequests',
                'myCompletedRequests',
                'myRecentRequests'
            ));
        }

        // -------------------------------------------------------------
        // IF ROLE IS ADMIN OR OJT (ICT STAFF)
        // -------------------------------------------------------------
        // Stats
        $pendingApprovals = ServiceRequest::where('status', 'Submitted')->count();
        $activeTasks = Task::whereIn('status', ['Pending', 'In Progress'])->count();
        $overdueTasks = Task::whereIn('status', ['Pending', 'In Progress'])
            ->where('due_datetime', '<', Carbon::now())
            ->count();

        $nextEvent = CalendarEvent::where('start_time', '>=', Carbon::now())
            ->where('status', '!=', 'Cancelled')
            ->orderBy('start_time', 'asc')
            ->first();

        // Panels
        $recentRequests = ServiceRequest::with('requester', 'unit')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $myTasks = Task::with('serviceRequest')
            ->where('assignee_id', $user->id)
            ->whereNotIn('status', ['Completed', 'Cancelled'])
            ->take(5)
            ->get();

        $unassignedTasks = Task::whereNull('assignee_id')
            ->whereNotIn('status', ['Completed', 'Cancelled'])
            ->take(5)
            ->get();

        // Calendar Data for DOM Rendering
        $calendarEventsToMap = CalendarEvent::where('start_time', '>=', Carbon::now()->subMonths(2))
            ->get()->map(function ($ev) {
                // If this calendar event is linked to a task, treat it as a task for click handling
                return [
                    'id' => $ev->task_id ? $ev->task_id : $ev->id,
                    'title' => $ev->title,
                    'start' => $ev->start_time->format('Y-m-d H:i:s'),
                    'end' => $ev->end_time ? $ev->end_time->format('Y-m-d H:i:s') : $ev->start_time->format('Y-m-d H:i:s'),
                    'status' => $ev->status,
                    'venue' => $ev->venue,
                    'description' => $ev->description,
                    'type' => $ev->task_id ? 'task' : 'event',
                ];
            });

        // Get task IDs already represented by a CalendarEvent to avoid duplicates
        $linkedTaskIds = CalendarEvent::whereNotNull('task_id')->pluck('task_id')->toArray();

        $taskDeadlinesToMap = Task::whereNotNull('due_datetime')
            ->where('due_datetime', '>=', Carbon::now()->subMonths(2))
            ->whereNotIn('id', $linkedTaskIds)
            ->whereNotIn('status', ['Cancelled'])
            ->get()->map(function ($task) {
                return [
                    'id' => $task->id,
                    'title' => 'Deadline: ' . $task->title,
                    'start' => $task->due_datetime->format('Y-m-d H:i:s'),
                    'end' => $task->due_datetime->format('Y-m-d H:i:s'),
                    'status' => $task->status,
                    'type' => 'task',
                ];
            });

        $calendarItems = $calendarEventsToMap->concat($taskDeadlinesToMap)->values();

        return view('dashboard.index', compact(
            'pendingApprovals',
            'activeTasks',
            'overdueTasks',
            'nextEvent',
            'recentRequests',
            'myTasks',
            'unassignedTasks',
            'calendarItems'
        ));
    }
}
