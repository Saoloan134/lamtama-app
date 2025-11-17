<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Consultation;
use App\Models\Customer;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Show the contact form.
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Store a new contact message.
     */
    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        Contact::create(array_merge($validated, ['status' => 'new']));

        return redirect()->route('contact')->with('success', 'Terima kasih atas pesan Anda! Kami akan segera menghubungi Anda.');
    }

    /**
     * Show the consultation form.
     */
    public function consultation()
    {
        return view('pages.consultation');
    }

    /**
     * Store a new consultation request.
     */
    public function storeConsultation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'preferred_date' => 'nullable|date',
            'subject' => 'required|string|max:255',
            'details' => 'required|string|max:5000',
        ]);

        // Create or find customer
        $customer = Customer::firstOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'address' => '',
            ]
        );

        // Create consultation request
        $consultation = Consultation::create([
            'customer_id' => $customer->id,
            'subject' => $validated['subject'],
            'details' => $validated['details'],
            'status' => 'pending',
            'preferred_date' => $validated['preferred_date'],
        ]);

        return redirect()->route('consultation.submitted')->with([
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'subject' => $validated['subject'],
            'preferredDate' => $validated['preferred_date'],
        ]);
    }

    public function consultationSubmitted(Request $request)
    {
        $consultation = null;
        
        // Get the last consultation if available
        if (auth()->check()) {
            $consultation = Consultation::where('customer_id', auth()->user()->id ?? null)
                ->latest()
                ->first();
        }
        
        return view('pages.consultation-submitted', [
            'consultation' => $consultation,
            'email' => session('email', 'N/A'),
            'phone' => session('phone', 'N/A'),
            'subject' => session('subject', 'N/A'),
            'preferredDate' => session('preferredDate'),
        ]);
    }
}
