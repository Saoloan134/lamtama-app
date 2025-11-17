<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\TestimonialInvite;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TestimonialInviteController extends Controller
{
    public function index()
    {
        $invites = TestimonialInvite::with('customer')->latest()->paginate(12);
        return view('admin.testimonials.invites.index', compact('invites'));
    }

    public function create(Request $request)
    {
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $prefillCustomer = $request->query('customer_id');
        return view('admin.testimonials.invites.create', compact('customers', 'prefillCustomer'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'expires_in_days' => 'nullable|integer|min:1|max:60',
        ]);

        // Compute expiry safely: when field is empty string, default to 14 days
        $days = $request->filled('expires_in_days') ? (int) $validated['expires_in_days'] : 14;
        $expiresAt = now()->addDays($days);

        $invite = TestimonialInvite::create([
            'customer_id' => $validated['customer_id'],
            'token' => TestimonialInvite::generateToken(),
            'expires_at' => $expiresAt,
        ]);

        $link = route('testimonial.invite.show', ['token' => $invite->token]);

        return redirect()->route('admin.testimonial-invites.index')
            ->with('success', 'Invitation created successfully. Copy and share this link: ' . $link);
    }

    public function destroy(TestimonialInvite $invite)
    {
        if ($invite->used_at) {
            return redirect()->back()->with('error', 'Invite already used and cannot be deleted.');
        }
        $invite->delete();
        return redirect()->back()->with('success', 'Invite deleted.');
    }
}
