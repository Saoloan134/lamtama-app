<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coffin;
use Illuminate\Http\Request;

class CoffinController extends Controller
{
    public function index()
    {
        $coffins = Coffin::latest()->paginate(10);
        return view('admin.coffins.index', compact('coffins'));
    }

    public function create()
    {
        return view('admin.coffins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        Coffin::create($validated);

        return redirect()->route('admin.coffins.index')
            ->with('success', 'Coffin created successfully');
    }

    public function show(Coffin $coffin)
    {
        return view('admin.coffins.show', compact('coffin'));
    }

    public function edit(Coffin $coffin)
    {
        return view('admin.coffins.edit', compact('coffin'));
    }

    public function update(Request $request, Coffin $coffin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        $coffin->update($validated);

        return redirect()->route('admin.coffins.index')
            ->with('success', 'Coffin updated successfully');
    }

    public function destroy(Coffin $coffin)
    {
        $coffin->delete();

        return redirect()->route('admin.coffins.index')
            ->with('success', 'Coffin deleted successfully');
    }
}