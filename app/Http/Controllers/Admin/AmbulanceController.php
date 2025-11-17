<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ambulance;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class AmbulanceController extends Controller
{
    public function index()
    {
        $ambulances = Ambulance::latest()->paginate(10);
        return view('admin.ambulances.index', compact('ambulances'));
    }

    public function create()
    {
        return view('admin.ambulances.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'plate_number' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        Ambulance::create($validated);

        return redirect()->route('admin.ambulances.index')
            ->with('success', 'Ambulance created successfully');
    }

    public function show(Ambulance $ambulance)
    {
        return view('admin.ambulances.show', compact('ambulance'));
    }

    public function edit(Ambulance $ambulance)
    {
        return view('admin.ambulances.edit', compact('ambulance'));
    }

    public function update(Request $request, Ambulance $ambulance)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'plate_number' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $ambulance->update($validated);

        return redirect()->route('admin.ambulances.index')
            ->with('success', 'Ambulance updated successfully');
    }

    public function destroy(Ambulance $ambulance)
    {
        $ambulance->delete();

        return redirect()->route('admin.ambulances.index')
            ->with('success', 'Ambulance deleted successfully');
    }
}