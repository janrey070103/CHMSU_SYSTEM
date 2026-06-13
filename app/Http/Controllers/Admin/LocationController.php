<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Location;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('campus')->orderBy('building')->get();
        return view('admin.locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'campus' => 'required|string|max:100',
            'building' => 'required|string|max:100',
            'room' => 'required|string|max:100'
        ]);

        Location::create($validated);
        return back()->with('success', 'Location added successfully.');
    }

    public function destroy(Location $location)
    {
        if ($location->serviceRequests()->count() > 0) {
            return back()->with('error', 'Cannot delete location because it is currently used by active requests.');
        }

        $location->delete();
        return back()->with('success', 'Location deleted successfully.');
    }
}
