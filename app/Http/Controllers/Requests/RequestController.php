<?php

namespace App\Http\Controllers\Requests;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use App\Models\Unit;
use App\Models\Location;
use App\Services\RequestService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RequestController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request)
    {
        $this->authorize('viewAny', ServiceRequest::class);
        $user = Auth::user();
        $query = ServiceRequest::with('requester', 'unit', 'location')->orderBy('created_at', 'desc');

        // RBAC logic for viewing
        if ($user->isRequester()) {
            $query->where('requester_id', $user->id);
        }

        $requests = $query->paginate(15);

        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        $this->authorize('create', ServiceRequest::class);
        $user = Auth::user();
        $units = Unit::all();
        $locations = Location::all();
        return view('requests.create', compact('units', 'locations', 'user'));
    }

    public function store(Request $request, RequestService $service)
    {
        $this->authorize('create', ServiceRequest::class);
        $user = Auth::user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:Technical Issue,Installation,Network/Connectivity,Laboratory Maintenance,Event Assistance',
            'unit_id' => 'required|exists:units,id',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string',
            'priority' => 'required|string|in:Low,Medium,High,Urgent',
            'preferred_datetime' => 'nullable|date',
        ]);

        // If the user is a Requester, force their assigned unit regardless of form input
        if ($user->isRequester() && $user->unit_id) {
            $validated['unit_id'] = $user->unit_id;
        }

        $service->submitRequest($validated, Auth::id());

        return redirect()->route('requests.index')->with('success', 'Request submitted successfully.');
    }

    public function close(ServiceRequest $request, RequestService $service)
    {
        $this->authorize('update', $request);

        $service->closeRequest($request);

        return back()->with('success', 'Request has been closed.');
    }

    public function reopen(Request $httpRequest, ServiceRequest $request, RequestService $service)
    {
        $this->authorize('update', $request);

        $service->reopenRequest($request, $httpRequest->input('reason', ''));

        return back()->with('success', 'Request has been reopened.');
    }

    public function partial(ServiceRequest $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $request);
        $request->load('requester', 'unit', 'location', 'tasks.assignee');
        return view('requests.partial', compact('request')); // This returns HTML snippet for drawer
    }
}
