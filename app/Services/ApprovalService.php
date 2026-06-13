<?php

namespace App\Services;

use App\Models\ServiceRequest;
use App\Models\Task;

class ApprovalService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function approve(ServiceRequest $request)
    {
        // Prevent duplicate task generation via idempotency check
        if (in_array($request->status, ['Approved', 'In Progress', 'Completed', 'Closed', 'Rejected'])) {
            return null;
        }

        $request->update(['status' => 'Approved']);

        // Auto-create task on approval
        $task = Task::create([
            'service_request_id' => $request->id,
            'unit_id' => $request->unit_id,
            'location_id' => $request->location_id,
            'title' => 'Task for: ' . $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'Pending',
            'due_datetime' => $request->preferred_datetime,
        ]);

        // Notify the requester that their request was approved
        if ($request->requester_id) {
            $this->notificationService->sendNotification(
                $request->requester_id,
                'request_approved',
                "Your request {$request->reference_code} has been approved.",
                route('requests.index')
            );
        }

        return $task;
    }

    public function reject(ServiceRequest $request, $reason)
    {
        $request->update(['status' => 'Rejected']);

        // Notify the requester that their request was rejected
        if ($request->requester_id) {
            $this->notificationService->sendNotification(
                $request->requester_id,
                'request_rejected',
                "Your request {$request->reference_code} has been rejected. Reason: {$reason}",
                route('requests.index')
            );
        }

        return $request;
    }

    public function needsClarification(ServiceRequest $request, $reason)
    {
        $request->update(['status' => 'Needs Clarification']);

        // Notify the requester
        if ($request->requester_id) {
            $this->notificationService->sendNotification(
                $request->requester_id,
                'request_clarification',
                "Your request {$request->reference_code} needs clarification: {$reason}",
                route('requests.index')
            );
        }

        return $request;
    }
}
