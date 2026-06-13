<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Unit;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::orderBy('name')->get();
        return view('admin.units.index', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        Unit::create($validated);
        return back()->with('success', 'Unit added successfully.');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->users()->count() > 0 || $unit->serviceRequests()->count() > 0) {
            return back()->with('error', 'Cannot delete unit because it is currently in use.');
        }

        $unit->delete();
        return back()->with('success', 'Unit deleted successfully.');
    }
}
