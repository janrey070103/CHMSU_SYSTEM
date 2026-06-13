<?php

namespace App\Services;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Str;

class RequestService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function submitRequest(array $data, $requesterId)
    {
        $data['requester_id'] = $requesterId;
        $data['status'] = 'Submitted';
        $data['reference_code'] = 'REQ-' . strtoupper(Str::random(8));

        $request = ServiceRequest::create($data);

        // Notify all admins about the new request
        $admins = User::whereHas('role', fn($q) => $q->where('name', 'Admin'))->get();
        foreach ($admins as $admin) {
            $this->notificationService->sendNotification(
                $admin->id,
                'new_request',
                "New service request {$request->reference_code} submitted by " . ($request->requester->name ?? 'a user') . ".",
                route('requests.index')
            );
        }

        return $request;
    }

    public function updateRequest(ServiceRequest $request, array $data)
    {
        $request->update($data);
        return $request;
    }

    public function closeRequest(ServiceRequest $request)
    {
        $request->update(['status' => 'Closed']);

        // Notify requester
        if ($request->requester_id) {
            $this->notificationService->sendNotification(
                $request->requester_id,
                'request_closed',
                "Your request {$request->reference_code} has been closed.",
                route('requests.index')
            );
        }

        return $request;
    }

    public function confirmResolution(ServiceRequest $request)
    {
        $request->update(['status' => 'Closed']);
        return $request;
    }

    public function reopenRequest(ServiceRequest $request, $reason)
    {
        $request->update([
            'status' => 'Reopened',
        ]);

        // Notify admins about reopening
        $admins = User::whereHas('role', fn($q) => $q->where('name', 'Admin'))->get();
        foreach ($admins as $admin) {
            $this->notificationService->sendNotification(
                $admin->id,
                'request_reopened',
                "Request {$request->reference_code} has been reopened.",
                route('requests.index')
            );
        }

        return $request;
    }
}
