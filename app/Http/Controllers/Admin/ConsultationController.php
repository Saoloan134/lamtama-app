<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $query = Consultation::with('customer')->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by customer
        if ($request->filled('customer')) {
            $query->whereHas('customer', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer . '%')
                  ->orWhere('email', 'like', '%' . $request->customer . '%');
            });
        }

        // Filter by date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        $consultations = $query->paginate(15);
        $staff = User::whereIn('role', ['staff', 'admin'])->where('id', '!=', auth()->id())->get();

        return view('admin.consultations.index', compact('consultations', 'staff'));
    }

    public function show(Consultation $consultation)
    {
        $consultation->load('customer');
        $staff = User::whereIn('role', ['staff', 'admin'])->where('id', '!=', auth()->id())->get();
        return view('admin.consultations.show', compact('consultation', 'staff'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,scheduled,completed,cancelled',
            'scheduled_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
            'assigned_staff' => 'nullable|exists:users,id',
        ]);

        $data = [
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $consultation->notes,
        ];

        if ($validated['scheduled_at']) {
            $data['scheduled_at'] = $validated['scheduled_at'];
        }

        if ($validated['completed_at']) {
            $data['completed_at'] = $validated['completed_at'];
        }

        if ($validated['assigned_staff']) {
            $data['assigned_staff_id'] = $validated['assigned_staff'];
        }

        $consultation->update($data);

        return redirect()->route('admin.consultations.index')
            ->with('success', 'Consultation updated successfully');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();

        return redirect()->route('admin.consultations.index')
            ->with('success', 'Consultation deleted successfully');
    }
}