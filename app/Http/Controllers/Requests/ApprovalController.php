<?php

namespace App\Http\Controllers\Requests;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Services\ApprovalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ApprovalController extends Controller
{
    public function approve(ServiceRequest $request, ApprovalService $service)
    {
        Gate::authorize('approve', $request);

        $service->approve($request);

        return back()->with('success', 'Request approved. A new task has been automatically generated.');
    }

    public function reject(Request $httpRequest, ServiceRequest $request, ApprovalService $service)
    {
        Gate::authorize('approve', $request); // Admin only auth

        $service->reject($request, $httpRequest->input('reason', 'No reason provided'));

        return back()->with('success', 'Request rejected.');
    }

    public function clarify(Request $httpRequest, ServiceRequest $request, ApprovalService $service)
    {
        Gate::authorize('approve', $request);

        $service->needsClarification($request, $httpRequest->input('reason', 'No reason provided'));

        return back()->with('success', 'Request marked as Needs Clarification.');
    }
}
