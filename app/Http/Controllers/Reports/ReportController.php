<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\ServiceRequest;
use App\Models\Task;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Date Filtering
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->subDays(29)->startOfDay();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfDay();

        // High-level Metrics
        $totalRequests = ServiceRequest::whereBetween('created_at', [$startDate, $endDate])->count();
        $completedRequests = ServiceRequest::whereBetween('created_at', [$startDate, $endDate])->where('status', 'Closed')->count();
        $totalTasks = Task::whereBetween('created_at', [$startDate, $endDate])->count();
        $completedTasks = Task::whereBetween('created_at', [$startDate, $endDate])->where('status', 'Completed')->count();

        // Requests by Unit
        $requestsByUnit = ServiceRequest::selectRaw('unit_id, count(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('unit')
            ->groupBy('unit_id')
            ->get();

        // 1. Trend Analysis (Requests per day)
        $requestsTrend = ServiceRequest::selectRaw('DATE(created_at) as date, count(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date');

        $completedTasksData = Task::selectRaw('DATE(updated_at) as date, count(*) as count')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->where('status', 'Completed')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date');

        // Fill in missing dates with 0
        $trendDates = [];
        $trendCounts = [];
        $completedTasksCounts = [];
        $period = new \DatePeriod($startDate, new \DateInterval('P1D'), $endDate->copy()->addDay());
        foreach ($period as $dt) {
            $dateStr = $dt->format('Y-m-d');
            $trendDates[] = $dt->format('M d');
            $trendCounts[] = (int) $requestsTrend->get($dateStr, 0);
            $completedTasksCounts[] = (int) $completedTasksData->get($dateStr, 0);
        }

        // 2. Category Breakdown (by 'type')
        $requestsByCategory = ServiceRequest::selectRaw('type, count(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('type')
            ->get();

        $categoryNames = $requestsByCategory->map(fn($item) => $item->type ?? 'Unspecified')->values()->toArray();
        $categoryCounts = $requestsByCategory->pluck('count')->map(fn($c) => (int) $c)->values()->toArray();

        // 3. Staff Workload (Completed vs Open tasks per assignee)
        $staffWorkload = DB::table('users')
            ->join('task_user', 'users.id', '=', 'task_user.user_id')
            ->join('tasks', 'tasks.id', '=', 'task_user.task_id')
            ->whereBetween('tasks.created_at', [$startDate, $endDate])
            ->selectRaw("users.name, 
                         SUM(CASE WHEN tasks.status = 'Completed' THEN 1 ELSE 0 END) as completed_count,
                         SUM(CASE WHEN tasks.status != 'Completed' THEN 1 ELSE 0 END) as open_count")
            ->groupBy('users.id', 'users.name')
            ->get();

        $staffNames = $staffWorkload->pluck('name')->values()->toArray();
        $staffCompleted = $staffWorkload->pluck('completed_count')->map(fn($c) => (int) $c)->values()->toArray();
        $staffOpen = $staffWorkload->pluck('open_count')->map(fn($c) => (int) $c)->values()->toArray();

        return view('reports.index', compact(
            'totalRequests',
            'completedRequests',
            'totalTasks',
            'completedTasks',
            'requestsByUnit',
            'startDate',
            'endDate',
            'trendDates',
            'trendCounts',
            'completedTasksCounts',
            'categoryNames',
            'categoryCounts',
            'staffNames',
            'staffCompleted',
            'staffOpen'
        ));
    }
}
