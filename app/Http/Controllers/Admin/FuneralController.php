<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Funeral;
use App\Models\Order;
use App\Models\Team;
use Illuminate\Http\Request;

class FuneralController extends Controller
{
    public function index()
    {
        $funerals = Funeral::with(['customer'])->latest()->paginate(10);
        return view('admin.funerals.index', compact('funerals'));
    }

    public function create()
    {
        $customers = \App\Models\Customer::all();
        return view('admin.funerals.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'deceased_name' => 'required|string|max:255',
            'customer_id' => 'nullable|exists:customers,id',
            'date_of_death' => 'nullable|date',
            'burial_date' => 'nullable|date',
            'location' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
        ]);

        Funeral::create($validated);

        return redirect()->route('admin.funerals.index')
            ->with('success', 'Funeral service created successfully');
    }

    public function show(Funeral $funeral)
    {
        $funeral->load(['customer']);
        return view('admin.funerals.show', compact('funeral'));
    }

    public function edit(Funeral $funeral)
    {
        $customers = \App\Models\Customer::all();
        return view('admin.funerals.edit', compact('funeral', 'customers'));
    }

    public function update(Request $request, Funeral $funeral)
    {
        $validated = $request->validate([
            'deceased_name' => 'required|string|max:255',
            'customer_id' => 'nullable|exists:customers,id',
            'date_of_death' => 'nullable|date',
            'burial_date' => 'nullable|date',
            'location' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
        ]);

        $funeral->update($validated);

        return redirect()->route('admin.funerals.index')
            ->with('success', 'Funeral service updated successfully');
    }

    public function destroy(Funeral $funeral)
    {
        $funeral->delete();

        return redirect()->route('admin.funerals.index')
            ->with('success', 'Funeral service deleted successfully');
    }
}