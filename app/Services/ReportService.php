<?php

namespace App\Services;

use App\Models\ServiceRequest;
use App\Models\Task;
use App\Models\Unit;

class ReportService
{
    public function getDashboardCounts()
    {
        return [
            'pending_approvals' => ServiceRequest::where('status', 'Submitted')->count(),
            'active_tasks' => Task::whereIn('status', ['Pending', 'In Progress'])->count(),
            'total_units' => Unit::count(),
        ];
    }
}

