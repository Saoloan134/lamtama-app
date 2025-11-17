<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class PublicTestimonialController extends Controller
{
    /**
     * Show approved testimonials and the submission form.
     */
    public function index()
    {
        $testimonials = Testimonial::query()
            ->where('status', 'approved')
            ->latest()
            ->paginate(8);

        return view('pages.testimonials', compact('testimonials'));
    }

    /**
     * Store a new testimonial as pending.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Testimonial::create([
            'customer_name' => $validated['name'],
            'message' => $validated['message'],
            'rating' => $validated['rating'],
            'status' => 'pending',
        ]);

        return redirect()->route('testimonials')
            ->with('success', 'Terima kasih! Testimoni Anda sudah terkirim dan menunggu persetujuan admin.');
    }

    /**
     * Show token-based invite form.
     */
    public function showInvite(string $token)
    {
        $invite = \App\Models\TestimonialInvite::with('customer')->where('token', $token)->first();
        if (!$invite) {
            abort(404);
        }
        if ($invite->used_at) {
            return view('pages.testimonial-invite-used');
        }
        if ($invite->expires_at && $invite->expires_at->isPast()) {
            return view('pages.testimonial-invite-expired');
        }

        return view('pages.testimonial-invite', compact('invite'));
    }

    /**
     * Submit token-based invite.
     */
    public function submitInvite(Request $request, string $token)
    {
        $invite = \App\Models\TestimonialInvite::where('token', $token)->firstOrFail();
        if ($invite->used_at || ($invite->expires_at && $invite->expires_at->isPast())) {
            return redirect()->route('testimonial.invite.show', $token)->with('error', 'Link tidak valid');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:2000',
        ]);

        // Create testimonial associated to the customer
        \App\Models\Testimonial::create([
            'customer_id' => $invite->customer_id,
            'customer_name' => optional($invite->customer)->name,
            'message' => $validated['message'],
            'rating' => $validated['rating'],
            'status' => 'pending',
        ]);

        $invite->update(['used_at' => now()]);

        return redirect()->route('testimonials')->with('success', 'Terima kasih! Testimoni Anda telah dikirim dan menunggu persetujuan.');
    }
}
